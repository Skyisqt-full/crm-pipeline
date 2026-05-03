<x-layouts.app title="Панель · CRM Pipeline" page-title="Панель" page-subtitle="Командные показатели, воронка и последние события">
    <x-slot:actions>
        @unless (auth()->user()->isReadOnly())
            <a href="{{ route('leads.create') }}" class="crm-btn-primary">Новый лид</a>
        @endunless
    </x-slot:actions>

    <div class="crm-page grid grid-rows-[auto_minmax(0,1fr)_auto] gap-3">
        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
            <x-kpi-card label="Новые лиды" :value="$kpis['newLeads']" hint="статус: новый" tone="blue" />
            <x-kpi-card label="Активные сделки" :value="$kpis['activeDeals']" hint="открытая воронка" />
            <x-kpi-card label="Сумма воронки" value="${{ number_format($kpis['pipelineValue'], 0, '.', ' ') }}" hint="общая сумма" tone="amber" />
            <x-kpi-card label="Выигранная выручка" value="${{ number_format($kpis['wonRevenue'], 0, '.', ' ') }}" hint="закрыто успешно" tone="green" />
            <x-kpi-card label="Конверсия" value="{{ $kpis['conversionRate'] }}%" hint="лид -> сделка" tone="blue" />
        </section>

        <section class="grid min-h-0 gap-3 xl:grid-cols-[1.18fr_0.82fr]">
            <div class="crm-panel min-h-0 p-3">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-crm-text">Воронка по стадиям</h2>
                        <p class="text-xs text-crm-muted">Количество и сумма сделок по стадиям.</p>
                    </div>
                    <a href="{{ route('pipeline.index') }}" class="text-xs font-semibold text-crm-primary hover:text-crm-primary-dark">Открыть доску</a>
                </div>

                <div class="space-y-2.5">
                    @php $maxAmount = max($stageTotals->max('amount'), 1); @endphp
                    @foreach ($stageTotals as $stageTotal)
                        <div>
                            <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                                <div class="flex min-w-0 items-center gap-2">
                                    <x-badge :tone="$stageTotal['stage']->badgeTone()">{{ $stageTotal['stage']->label() }}</x-badge>
                                    <span class="text-xs text-crm-muted">{{ $stageTotal['count'] }} сделок</span>
                                </div>
                                <div class="shrink-0 font-semibold text-crm-text">${{ number_format($stageTotal['amount'], 0, '.', ' ') }}</div>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-crm-primary" style="width: {{ max(4, ($stageTotal['amount'] / $maxAmount) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid min-h-0 grid-rows-[minmax(0,1fr)_auto] gap-3">
                <div class="crm-panel min-h-0 overflow-hidden p-3">
                    <div class="mb-3">
                        <h2 class="text-sm font-bold text-crm-text">Последние активности</h2>
                        <p class="text-xs text-crm-muted">Журнал событий по доступным записям.</p>
                    </div>
                    <x-activity-feed :activities="$activities->take(4)" />
                </div>

                <div class="crm-panel overflow-hidden">
                    <div class="border-b border-crm-border px-3 py-2">
                        <h2 class="text-sm font-bold text-crm-text">Сделки на закрытие</h2>
                        <p class="text-xs text-crm-muted">Плановая дата закрытия в ближайшие 21 день.</p>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($closingSoon->take(2) as $deal)
                            <a href="{{ route('deals.show', $deal) }}" class="block px-3 py-1.5 hover:bg-slate-50">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="truncate text-[13px] font-semibold text-crm-text">{{ $deal->title }}</div>
                                        <div class="truncate text-xs text-crm-muted">{{ $deal->company }} · {{ $deal->owner->name }}</div>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <div class="text-[13px] font-bold">${{ number_format((float) $deal->amount, 0, '.', ' ') }}</div>
                                        <div class="text-xs text-crm-muted">{{ $deal->expected_close_date?->format('d.m') }}</div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="p-3 text-sm text-crm-muted">Нет сделок на закрытие.</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </section>

        <section class="crm-panel p-3">
            <div class="mb-3 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-crm-text">Краткий вид воронки</h2>
                    <p class="text-xs text-crm-muted">Сжатый вид канбана для быстрого контроля.</p>
                </div>
            </div>
            <div class="grid gap-2 md:grid-cols-3 xl:grid-cols-6">
                @foreach ($boardPreview as $column)
                    <div class="relative rounded-lg border border-crm-border bg-crm-bg p-2.5 pr-7">
                        <x-badge :tone="$column['stage']->badgeTone()" class="max-w-[calc(100%-1.25rem)] truncate !px-1.5 !text-[11px]">{{ $column['stage']->label() }}</x-badge>
                        <span class="absolute right-2.5 top-2.5 text-xs font-semibold text-crm-muted">{{ $column['count'] }}</span>
                        <div class="mt-3 whitespace-nowrap text-base font-bold text-crm-text">${{ number_format($column['amount'] / 1000, 0) }} тыс.</div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
