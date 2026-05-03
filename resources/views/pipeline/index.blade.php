<x-layouts.app title="Доска воронки · CRM Pipeline" page-title="Доска воронки" page-subtitle="Канбан по стадиям сделок: сумма, количество и быстрые действия">
    <x-slot:actions>
        @can('create', \App\Models\Deal::class)
            <a href="{{ route('deals.create') }}" class="crm-btn-primary">Новая сделка</a>
        @endcan
    </x-slot:actions>

    <div class="crm-page">
        <div class="grid h-full min-h-0 grid-cols-6 gap-2">
            @foreach ($board as $column)
                <section class="crm-panel flex min-h-0 min-w-0 flex-col overflow-hidden" x-data="{ pulse: false }">
                    <div class="border-b border-crm-border bg-slate-50 p-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <x-badge :tone="$column['stage']->badgeTone()" class="max-w-[calc(100%-2rem)] truncate">{{ $column['stage']->label() }}</x-badge>
                            <span class="rounded-md bg-white px-2 py-1 text-xs font-bold text-crm-muted">{{ $column['count'] }}</span>
                        </div>
                        <div class="mt-2 truncate text-base font-bold text-crm-text">${{ number_format($column['amount'], 0, '.', ' ') }}</div>
                    </div>

                    <div class="min-h-0 flex-1 space-y-2 overflow-hidden p-2">
                        @forelse ($column['deals'] as $deal)
                            <article
                                class="rounded-lg border border-slate-200 bg-white p-2 shadow-[0_1px_1px_rgba(23,32,38,0.03)] hover:border-crm-primary/40 hover:shadow-[0_5px_14px_rgba(23,32,38,0.08)]"
                                :class="{ 'ring-2 ring-crm-primary/20': pulse }"
                            >
                                <a href="{{ route('deals.show', $deal) }}" class="block">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <div class="truncate text-xs font-bold text-crm-text">{{ $deal->title }}</div>
                                            <div class="truncate text-[11px] text-crm-muted">{{ $deal->company }}</div>
                                        </div>
                                        <div class="shrink-0 text-right">
                                            <div class="text-xs font-bold">${{ number_format((float) $deal->amount, 0, '.', ' ') }}</div>
                                            <div class="text-[11px] text-crm-muted">{{ $deal->probability }}%</div>
                                        </div>
                                    </div>
                                    <div class="mt-2 flex items-center justify-between gap-2 text-[11px] text-crm-muted">
                                        <span class="truncate">{{ $deal->owner->name }}</span>
                                        <span>{{ $deal->expected_close_date?->format('d.m') ?: 'без даты' }}</span>
                                    </div>
                                </a>

                                @can('moveStage', $deal)
                                    <div class="mt-2 grid grid-cols-2 gap-2">
                                        @if ($deal->stage->previous())
                                            <form method="POST" action="{{ route('deals.stage.update', $deal) }}" @submit="pulse = true">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="stage" value="{{ $deal->stage->previous()->value }}">
                                                <button class="crm-btn-secondary w-full px-2 py-1 text-[11px]">Назад</button>
                                            </form>
                                        @else
                                            <span></span>
                                        @endif
                                        @if ($deal->stage->next())
                                            <form method="POST" action="{{ route('deals.stage.update', $deal) }}" @submit="pulse = true">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="stage" value="{{ $deal->stage->next()->value }}">
                                                <button class="crm-btn-primary w-full px-2 py-1 text-[11px]">Дальше</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('deals.stage.update', $deal) }}" @submit="pulse = true">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="stage" value="{{ \App\Enums\DealStage::Negotiation->value }}">
                                                <button class="crm-btn-secondary w-full px-2 py-1 text-[11px]">Вернуть</button>
                                            </form>
                                        @endif
                                    </div>
                                @endcan
                            </article>
                        @empty
                            <div class="rounded-lg border border-dashed border-slate-300 bg-white p-3 text-center text-xs text-crm-muted">
                                Нет сделок на стадии.
                            </div>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-layouts.app>
