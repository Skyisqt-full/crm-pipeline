<x-layouts.app title="Сделки · CRM Pipeline" page-title="Сделки" page-subtitle="Суммы, вероятности и плановые даты закрытия">
    <x-slot:actions>
        @can('create', \App\Models\Deal::class)
            <a href="{{ route('deals.create') }}" class="crm-btn-primary">Новая сделка</a>
        @endcan
    </x-slot:actions>

    <div class="crm-page flex flex-col gap-3">
        <div class="crm-panel p-3" x-data="{ filters: true }">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold">Фильтры сделок</h2>
                    <p class="text-xs text-crm-muted">Стадия, ответственный, статус и поиск по компании.</p>
                </div>
                <button class="crm-btn-secondary py-1 text-xs" @click="filters = !filters">Фильтры</button>
            </div>
            <form x-show="filters" x-transition method="GET" action="{{ route('deals.index') }}" class="mt-3 grid gap-2 md:grid-cols-6">
                <input name="search" value="{{ $filters['search'] ?? '' }}" class="crm-input md:col-span-2" placeholder="Поиск по сделке, компании или контакту">
                <select name="stage" class="crm-input">
                    <option value="">Все стадии</option>
                    @foreach ($stages as $stage)
                        <option value="{{ $stage->value }}" @selected(($filters['stage'] ?? '') === $stage->value)>{{ $stage->label() }}</option>
                    @endforeach
                </select>
                <select name="status" class="crm-input">
                    <option value="">Все статусы</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <select name="owner_id" class="crm-input">
                    <option value="">Все ответственные</option>
                    @foreach ($owners as $owner)
                        <option value="{{ $owner->id }}" @selected((string) ($filters['owner_id'] ?? '') === (string) $owner->id)>{{ $owner->name }}</option>
                    @endforeach
                </select>
                <div class="flex items-center gap-2">
                    <button class="crm-btn-primary">Применить</button>
                    <a href="{{ route('deals.index') }}" class="crm-btn-secondary">Сбросить</a>
                </div>
            </form>
        </div>

        <div class="crm-panel min-h-0 flex-1 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="crm-table w-full min-w-[1000px]">
                <thead>
                    <tr>
                        <th>Сделка</th>
                        <th>Стадия</th>
                        <th>Ответственный</th>
                        <th>Сумма</th>
                        <th>Вероятность</th>
                        <th>План закрытия</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($deals as $deal)
                        <tr class="hover:bg-slate-50">
                            <td>
                                <div class="font-semibold text-crm-text">{{ $deal->title }}</div>
                                <div class="text-xs text-crm-muted">{{ $deal->company }} · {{ $deal->contact_name }}</div>
                            </td>
                            <td><x-badge :tone="$deal->stage->badgeTone()">{{ $deal->stage->label() }}</x-badge></td>
                            <td>{{ $deal->owner->name }}</td>
                            <td class="font-semibold">${{ number_format((float) $deal->amount, 0, '.', ' ') }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 w-16 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-crm-primary" style="width: {{ $deal->probability }}%"></div>
                                    </div>
                                    <span class="text-xs text-crm-muted">{{ $deal->probability }}%</span>
                                </div>
                            </td>
                            <td class="text-crm-muted">{{ $deal->expected_close_date?->format('d.m.Y') ?: 'не задано' }}</td>
                            <td><x-badge :tone="$deal->status->badgeTone()">{{ $deal->status->label() }}</x-badge></td>
                            <td class="text-right">
                                <a href="{{ route('deals.show', $deal) }}" class="text-sm font-semibold text-crm-primary hover:text-crm-primary-dark">Открыть</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-crm-muted">Сделки не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            <div class="border-t border-crm-border px-3 py-2">
                {{ $deals->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
