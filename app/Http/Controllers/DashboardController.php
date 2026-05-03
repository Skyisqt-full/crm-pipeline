<?php

namespace App\Http\Controllers;

use App\Enums\DealStage;
use App\Enums\DealStatus;
use App\Enums\LeadStatus;
use App\Models\ActivityLog;
use App\Models\Deal;
use App\Models\Lead;
use App\Services\PipelineService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, PipelineService $pipelineService): View
    {
        $user = $request->user();

        $leadQuery = Lead::query()->visibleTo($user);
        $dealQuery = Deal::query()->visibleTo($user);

        $totalLeads = (clone $leadQuery)->count();
        $convertedLeads = (clone $leadQuery)->where('status', LeadStatus::Converted->value)->count();
        $activeDeals = (clone $dealQuery)->where('status', DealStatus::Open->value);

        $stageTotals = collect(DealStage::cases())->map(function (DealStage $stage) use ($dealQuery) {
            $query = (clone $dealQuery)->where('stage', $stage->value);

            return [
                'stage' => $stage,
                'count' => (clone $query)->count(),
                'amount' => (float) (clone $query)->sum('amount'),
            ];
        });

        $visibleLeadIds = (clone $leadQuery)->pluck('id');
        $visibleDealIds = (clone $dealQuery)->pluck('id');

        $activities = ActivityLog::query()
            ->with('user')
            ->where(function ($query) use ($visibleLeadIds, $visibleDealIds) {
                $query->where(function ($leadQuery) use ($visibleLeadIds) {
                    $leadQuery->where('entity_type', Lead::class)->whereIn('entity_id', $visibleLeadIds);
                })->orWhere(function ($dealQuery) use ($visibleDealIds) {
                    $dealQuery->where('entity_type', Deal::class)->whereIn('entity_id', $visibleDealIds);
                });
            })
            ->latest()
            ->limit(9)
            ->get();

        return view('dashboard.index', [
            'kpis' => [
                'newLeads' => (clone $leadQuery)->where('status', LeadStatus::New->value)->count(),
                'activeDeals' => (clone $activeDeals)->count(),
                'pipelineValue' => (float) (clone $activeDeals)->sum('amount'),
                'wonRevenue' => (float) (clone $dealQuery)->where('status', DealStatus::Won->value)->sum('amount'),
                'conversionRate' => $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 1) : 0,
            ],
            'stageTotals' => $stageTotals,
            'activities' => $activities,
            'closingSoon' => (clone $dealQuery)
                ->where('status', DealStatus::Open->value)
                ->whereBetween('expected_close_date', [now()->toDateString(), now()->addDays(21)->toDateString()])
                ->with('owner')
                ->orderBy('expected_close_date')
                ->limit(5)
                ->get(),
            'boardPreview' => $pipelineService->boardFor($user),
        ]);
    }
}
