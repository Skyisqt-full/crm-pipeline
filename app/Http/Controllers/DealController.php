<?php

namespace App\Http\Controllers;

use App\Enums\DealStage;
use App\Enums\DealStatus;
use App\Http\Requests\StoreDealRequest;
use App\Http\Requests\UpdateDealRequest;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\CrmExportProvider;
use App\Services\PipelineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Deal::class);

        $user = $request->user();
        $query = Deal::query()->visibleTo($user)->with('owner', 'lead')->latest();

        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = '%'.$request->string('search')->trim().'%';
            $query->where(function ($nested) use ($search) {
                $nested->where('title', 'like', $search)
                    ->orWhere('company', 'like', $search)
                    ->orWhere('contact_name', 'like', $search);
            });
        });
        $query->when($request->filled('stage'), fn ($query) => $query->where('stage', $request->string('stage')));
        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));

        if ($user->canManageAllRecords()) {
            $query->when($request->filled('owner_id'), fn ($query) => $query->where('owner_id', $request->integer('owner_id')));
        }

        return view('deals.index', [
            'deals' => $query->paginate(8)->withQueryString(),
            'stages' => DealStage::cases(),
            'statuses' => DealStatus::cases(),
            'owners' => $this->ownersFor($user),
            'filters' => $request->only(['search', 'stage', 'status', 'owner_id']),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Deal::class);

        return view('deals.create', [
            'deal' => new Deal([
                'stage' => DealStage::Incoming,
                'status' => DealStatus::Open,
                'probability' => DealStage::Incoming->defaultProbability(),
                'currency' => 'USD',
                'owner_id' => $request->user()->id,
            ]),
            'stages' => DealStage::cases(),
            'statuses' => DealStatus::cases(),
            'owners' => $this->ownersFor($request->user()),
            'leads' => Lead::query()->visibleTo($request->user())->where('status', '!=', 'converted')->orderBy('company')->limit(50)->get(),
        ]);
    }

    public function store(StoreDealRequest $request, ActivityLogger $activityLogger, CrmExportProvider $crmExportProvider): RedirectResponse
    {
        $data = $request->validated();
        $data['owner_id'] = $request->user()->canManageAllRecords() ? $data['owner_id'] : $request->user()->id;
        $data['currency'] = strtoupper($data['currency']);
        $stage = DealStage::from($data['stage']);
        $data['status'] = match ($stage) {
            DealStage::Won => DealStatus::Won,
            DealStage::Lost => DealStatus::Lost,
            default => DealStatus::Open,
        };

        $deal = Deal::create($data);

        $activityLogger->log($request->user(), $deal, 'deal.created', [
            'stage' => $deal->stage->value,
            'amount' => $deal->amount,
        ]);
        $crmExportProvider->dealEvent($deal, 'created');

        return redirect()->route('deals.show', $deal)->with('toast', 'Сделка создана.');
    }

    public function show(Deal $deal): View
    {
        $this->authorize('view', $deal);

        return view('deals.show', [
            'deal' => $deal->load(['owner', 'lead', 'comments.user']),
            'activities' => $deal->activities()->with('user')->limit(8)->get(),
        ]);
    }

    public function edit(Request $request, Deal $deal): View
    {
        $this->authorize('update', $deal);

        return view('deals.edit', [
            'deal' => $deal,
            'stages' => DealStage::cases(),
            'statuses' => DealStatus::cases(),
            'owners' => $this->ownersFor($request->user()),
            'leads' => Lead::query()->visibleTo($request->user())->orderBy('company')->limit(50)->get(),
        ]);
    }

    public function update(UpdateDealRequest $request, Deal $deal, ActivityLogger $activityLogger, PipelineService $pipelineService): RedirectResponse
    {
        $data = $request->validated();
        $data['owner_id'] = $request->user()->canManageAllRecords() ? $data['owner_id'] : $request->user()->id;
        $data['currency'] = strtoupper($data['currency']);
        $targetStage = DealStage::from($data['stage']);
        unset($data['stage']);
        $before = $deal->only(['amount', 'probability', 'stage', 'status', 'owner_id']);

        $deal->update($data);

        if ($deal->stage !== $targetStage) {
            $pipelineService->moveStage($deal, $targetStage, $request->user());
        } else {
            $activityLogger->log($request->user(), $deal, 'deal.updated', [
                'before' => $before,
                'after' => $deal->only(['amount', 'probability', 'stage', 'status', 'owner_id']),
            ]);
        }

        return redirect()->route('deals.show', $deal)->with('toast', 'Сделка обновлена.');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, User>
     */
    private function ownersFor(User $user)
    {
        if (! $user->canManageAllRecords()) {
            return User::query()->whereKey($user->id)->get();
        }

        return User::query()
            ->where('active', true)
            ->whereIn('role', ['admin', 'sales_manager', 'sales_rep'])
            ->orderBy('name')
            ->get();
    }
}
