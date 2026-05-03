<?php

namespace App\Http\Controllers;

use App\Enums\LeadStatus;
use App\Http\Requests\LeadConversionRequest;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Models\Lead;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\LeadConversionService;
use App\Services\MockNotificationProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Lead::class);

        $user = $request->user();
        $query = Lead::query()->visibleTo($user)->with('owner')->latest();

        $query->when($request->filled('search'), function ($query) use ($request) {
            $search = '%'.$request->string('search')->trim().'%';
            $query->where(function ($nested) use ($search) {
                $nested->where('name', 'like', $search)
                    ->orWhere('company', 'like', $search)
                    ->orWhere('email', 'like', $search);
            });
        });

        $query->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')));
        $query->when($request->filled('source'), fn ($query) => $query->where('source', $request->string('source')));

        if ($user->canManageAllRecords()) {
            $query->when($request->filled('owner_id'), fn ($query) => $query->where('owner_id', $request->integer('owner_id')));
        }

        return view('leads.index', [
            'leads' => $query->paginate(8)->withQueryString(),
            'statuses' => LeadStatus::cases(),
            'sources' => Lead::query()->select('source')->distinct()->orderBy('source')->pluck('source'),
            'owners' => $this->ownersFor($user),
            'filters' => $request->only(['search', 'status', 'source', 'owner_id']),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Lead::class);

        return view('leads.create', [
            'lead' => new Lead(['status' => LeadStatus::New, 'owner_id' => $request->user()->id]),
            'statuses' => LeadStatus::cases(),
            'owners' => $this->ownersFor($request->user()),
        ]);
    }

    public function store(StoreLeadRequest $request, ActivityLogger $activityLogger, MockNotificationProvider $notificationProvider): RedirectResponse
    {
        $data = $request->validated();
        $data['owner_id'] = $request->user()->canManageAllRecords() ? $data['owner_id'] : $request->user()->id;
        $data['estimated_budget'] = $data['estimated_budget'] ?? 0;

        $lead = Lead::create($data);

        $activityLogger->log($request->user(), $lead, 'lead.created', [
            'status' => $lead->status->value,
            'source' => $lead->source,
        ]);
        $notificationProvider->newLead($lead);

        return redirect()->route('leads.show', $lead)->with('toast', 'Лид создан и назначен ответственному.');
    }

    public function show(Lead $lead): View
    {
        $this->authorize('view', $lead);

        return view('leads.show', [
            'lead' => $lead->load(['owner', 'deals.owner', 'comments.user']),
            'activities' => $lead->activities()->with('user')->limit(8)->get(),
        ]);
    }

    public function edit(Request $request, Lead $lead): View
    {
        $this->authorize('update', $lead);

        return view('leads.edit', [
            'lead' => $lead,
            'statuses' => LeadStatus::cases(),
            'owners' => $this->ownersFor($request->user()),
        ]);
    }

    public function update(UpdateLeadRequest $request, Lead $lead, ActivityLogger $activityLogger): RedirectResponse
    {
        $data = $request->validated();
        $data['owner_id'] = $request->user()->canManageAllRecords() ? $data['owner_id'] : $request->user()->id;
        $before = $lead->only(['status', 'owner_id', 'estimated_budget']);

        $lead->update($data);

        $activityLogger->log($request->user(), $lead, 'lead.updated', [
            'before' => $before,
            'after' => $lead->only(['status', 'owner_id', 'estimated_budget']),
        ]);

        return redirect()->route('leads.show', $lead)->with('toast', 'Лид обновлен.');
    }

    public function convert(LeadConversionRequest $request, Lead $lead, LeadConversionService $conversionService): RedirectResponse
    {
        $deal = $conversionService->convert($lead, $request->user(), $request->validated());

        return redirect()->route('deals.show', $deal)->with('toast', 'Лид сконвертирован в сделку.');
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
