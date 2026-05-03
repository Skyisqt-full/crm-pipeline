<x-layouts.app title="{{ $deal->title }} · Сделка" page-title="{{ $deal->title }}" page-subtitle="{{ $deal->company }} · {{ $deal->contact_name }}">
    <x-slot:actions>
        @can('update', $deal)
            <a href="{{ route('deals.edit', $deal) }}" class="crm-btn-secondary">Редактировать</a>
        @endcan
    </x-slot:actions>

    <div class="crm-page grid min-h-0 gap-3 xl:grid-cols-[1fr_0.58fr]">
        <section class="min-h-0 space-y-3 overflow-hidden">
            <div class="crm-panel p-4">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :tone="$deal->stage->badgeTone()">{{ $deal->stage->label() }}</x-badge>
                            <x-badge :tone="$deal->status->badgeTone()">{{ $deal->status->label() }}</x-badge>
                            <span class="text-sm text-crm-muted">вероятность {{ $deal->probability }}%</span>
                        </div>
                        <h2 class="mt-2 text-lg font-bold text-crm-text">{{ $deal->company }}</h2>
                        <p class="mt-1 text-sm text-crm-muted">{{ $deal->contact_name }} · ответственный {{ $deal->owner->name }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-xs font-semibold uppercase text-crm-muted">Сумма</div>
                        <div class="mt-1 text-xl font-bold text-crm-text">{{ $deal->currency }} {{ number_format((float) $deal->amount, 0, '.', ' ') }}</div>
                        <div class="text-xs text-crm-muted">с учетом вероятности: ${{ number_format($deal->weightedAmount(), 0, '.', ' ') }}</div>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="mb-2 flex items-center justify-between text-xs font-semibold text-crm-muted">
                        <span>Вероятность</span>
                        <span>{{ $deal->probability }}%</span>
                    </div>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-crm-primary" style="width: {{ $deal->probability }}%"></div>
                    </div>
                </div>

                <dl class="mt-4 grid gap-3 border-t border-crm-border pt-3 md:grid-cols-3">
                    <div>
                        <dt class="crm-label">План закрытия</dt>
                        <dd class="text-sm font-semibold">{{ $deal->expected_close_date?->format('d.m.Y') ?: 'не задано' }}</dd>
                    </div>
                    <div>
                        <dt class="crm-label">Связанный лид</dt>
                        <dd class="text-sm">
                            @if ($deal->lead)
                                <a href="{{ route('leads.show', $deal->lead) }}" class="font-semibold text-crm-primary">{{ $deal->lead->company }}</a>
                            @else
                                нет
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="crm-label">Создана</dt>
                        <dd class="text-sm">{{ $deal->created_at->format('d.m.Y H:i') }}</dd>
                    </div>
                </dl>
            </div>

            @can('moveStage', $deal)
                <div class="crm-panel p-3" x-data="{ changed: false }">
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold">Управление стадией</h2>
                            <p class="text-xs text-crm-muted">Смена стадии пишет журнал действий и вызывает интеграцию-заглушку.</p>
                        </div>
                        <span x-show="changed" x-transition class="rounded-md bg-teal-50 px-2 py-1 text-xs font-semibold text-teal-800">готово к обновлению</span>
                    </div>
                    <form method="POST" action="{{ route('deals.stage.update', $deal) }}" class="grid gap-2 md:grid-cols-[1fr_auto]">
                        @csrf
                        @method('PATCH')
                        <select name="stage" class="crm-input" @change="changed = true">
                            @foreach (\App\Enums\DealStage::cases() as $stage)
                                <option value="{{ $stage->value }}" @selected($deal->stage === $stage)>{{ $stage->label() }}</option>
                            @endforeach
                        </select>
                        <button class="crm-btn-primary">Обновить стадию</button>
                    </form>
                </div>
            @endcan

            <x-comments :commentable="$deal" :comments="$deal->comments" />
        </section>

        <aside class="min-h-0 overflow-hidden">
            <div class="crm-panel p-3">
                <h2 class="mb-3 text-sm font-bold">Журнал действий</h2>
                <x-activity-feed :activities="$activities" />
            </div>
        </aside>
    </div>
</x-layouts.app>
