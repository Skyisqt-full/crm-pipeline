<x-layouts.app title="{{ $lead->company }} · Лид" page-title="{{ $lead->company }}" page-subtitle="{{ $lead->name }} · {{ $lead->email ?: 'без почты' }}">
    <x-slot:actions>
        @can('update', $lead)
            <a href="{{ route('leads.edit', $lead) }}" class="crm-btn-secondary">Редактировать</a>
        @endcan
    </x-slot:actions>

    <div class="crm-page grid min-h-0 gap-3 xl:grid-cols-[1fr_0.64fr]">
        <section class="min-h-0 space-y-3 overflow-hidden">
            <div class="crm-panel p-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <x-badge :tone="$lead->status->badgeTone()">{{ $lead->status->label() }}</x-badge>
                            <span class="text-sm text-crm-muted">{{ $lead->source }}</span>
                        </div>
                        <h2 class="mt-2 text-lg font-bold text-crm-text">{{ $lead->name }}</h2>
                        <p class="mt-1 text-sm text-crm-muted">{{ $lead->company }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-semibold uppercase text-crm-muted">Оценочный бюджет</div>
                        <div class="mt-1 text-xl font-bold text-crm-text">${{ number_format((float) $lead->estimated_budget, 0, '.', ' ') }}</div>
                    </div>
                </div>

                <dl class="mt-4 grid gap-3 border-t border-crm-border pt-3 md:grid-cols-3">
                    <div>
                        <dt class="crm-label">Ответственный</dt>
                        <dd class="text-sm font-semibold">{{ $lead->owner->name }}</dd>
                    </div>
                    <div>
                        <dt class="crm-label">Телефон</dt>
                        <dd class="text-sm">{{ $lead->phone ?: 'не указан' }}</dd>
                    </div>
                    <div>
                        <dt class="crm-label">Создан</dt>
                        <dd class="text-sm">{{ $lead->created_at->format('d.m.Y H:i') }}</dd>
                    </div>
                </dl>

                @if ($lead->notes)
                    <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm leading-5 text-slate-700">{{ $lead->notes }}</div>
                @endif
            </div>

            @can('convert', $lead)
                @if ($lead->status !== \App\Enums\LeadStatus::Converted)
                    <div class="crm-panel p-3" x-data="{ open: false }">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-bold">Конвертация в сделку</h2>
                                <p class="text-xs text-crm-muted">Создаст сделку на первой стадии и запишет событие в журнал.</p>
                            </div>
                            <button type="button" class="crm-btn-secondary py-1.5 text-xs" @click="open = !open">Конвертировать</button>
                        </div>
                        <form x-show="open" x-transition method="POST" action="{{ route('leads.convert', $lead) }}" class="mt-3 grid gap-2 md:grid-cols-4">
                            @csrf
                            <input name="title" class="crm-input md:col-span-2" value="{{ old('title', 'Сделка: '.$lead->company) }}" placeholder="Название сделки">
                            <input name="amount" type="number" step="100" min="0" class="crm-input" value="{{ old('amount', $lead->estimated_budget) }}">
                            <input name="expected_close_date" type="date" class="crm-input" value="{{ old('expected_close_date', now()->addDays(30)->toDateString()) }}">
                            <button class="crm-btn-primary md:col-span-4">Создать сделку из лида</button>
                        </form>
                    </div>
                @endif
            @endcan

            <x-comments :commentable="$lead" :comments="$lead->comments" />
        </section>

        <aside class="min-h-0 space-y-3 overflow-hidden">
            <div class="crm-panel p-3">
                <h2 class="text-sm font-bold">Связанные сделки</h2>
                <div class="mt-3 space-y-2">
                    @forelse ($lead->deals as $deal)
                        <a href="{{ route('deals.show', $deal) }}" class="block rounded-lg border border-slate-200 p-2.5 hover:border-crm-primary/40 hover:bg-slate-50">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold">{{ $deal->title }}</div>
                                    <div class="text-xs text-crm-muted">{{ $deal->stage->label() }}</div>
                                </div>
                                <div class="shrink-0 text-sm font-bold">${{ number_format((float) $deal->amount, 0, '.', ' ') }}</div>
                            </div>
                        </a>
                    @empty
                        <div class="text-sm text-crm-muted">Сделок пока нет.</div>
                    @endforelse
                </div>
            </div>

            <div class="crm-panel p-3">
                <h2 class="mb-3 text-sm font-bold">Журнал действий</h2>
                <x-activity-feed :activities="$activities" />
            </div>
        </aside>
    </div>
</x-layouts.app>
