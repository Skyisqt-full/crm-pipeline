<x-layouts.app title="Лиды · CRM Pipeline" page-title="Лиды" page-subtitle="Поиск, фильтры, конвертация и комментарии">
    <x-slot:actions>
        @can('create', \App\Models\Lead::class)
            <a href="{{ route('leads.create') }}" class="crm-btn-primary">Новый лид</a>
        @endcan
    </x-slot:actions>

    <div class="crm-page flex flex-col gap-3">
        <div class="crm-panel p-3" x-data="{ filters: true }">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold">Фильтры лидов</h2>
                    <p class="text-xs text-crm-muted">Поиск по имени, компании и почте.</p>
                </div>
                <button class="crm-btn-secondary py-1 text-xs" @click="filters = !filters">Фильтры</button>
            </div>
            <form x-show="filters" x-transition method="GET" action="{{ route('leads.index') }}" class="mt-3 grid gap-2 md:grid-cols-5">
                <input name="search" value="{{ $filters['search'] ?? '' }}" class="crm-input md:col-span-2" placeholder="Поиск по лиду, компании или почте">
                <select name="status" class="crm-input">
                    <option value="">Все статусы</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <select name="source" class="crm-input">
                    <option value="">Все источники</option>
                    @foreach ($sources as $source)
                        <option value="{{ $source }}" @selected(($filters['source'] ?? '') === $source)>{{ $source }}</option>
                    @endforeach
                </select>
                <select name="owner_id" class="crm-input">
                    <option value="">Все ответственные</option>
                    @foreach ($owners as $owner)
                        <option value="{{ $owner->id }}" @selected((string) ($filters['owner_id'] ?? '') === (string) $owner->id)>{{ $owner->name }}</option>
                    @endforeach
                </select>
                <div class="md:col-span-5 flex items-center gap-2">
                    <button class="crm-btn-primary">Применить</button>
                    <a href="{{ route('leads.index') }}" class="crm-btn-secondary">Сбросить</a>
                </div>
            </form>
        </div>

        <div class="crm-panel min-h-0 flex-1 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="crm-table w-full min-w-[920px]">
                <thead>
                    <tr>
                        <th>Лид</th>
                        <th>Источник</th>
                        <th>Статус</th>
                        <th>Ответственный</th>
                        <th>Бюджет</th>
                        <th>Создан</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leads as $lead)
                        <tr class="hover:bg-slate-50">
                            <td>
                                <div class="font-semibold text-crm-text">{{ $lead->name }}</div>
                                <div class="text-xs text-crm-muted">{{ $lead->company }} · {{ $lead->email ?: 'без почты' }}</div>
                            </td>
                            <td>{{ $lead->source }}</td>
                            <td><x-badge :tone="$lead->status->badgeTone()">{{ $lead->status->label() }}</x-badge></td>
                            <td>{{ $lead->owner->name }}</td>
                            <td>${{ number_format((float) $lead->estimated_budget, 0, '.', ' ') }}</td>
                            <td class="text-crm-muted">{{ $lead->created_at->format('d.m.Y') }}</td>
                            <td class="text-right">
                                <a href="{{ route('leads.show', $lead) }}" class="text-sm font-semibold text-crm-primary hover:text-crm-primary-dark">Открыть</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-crm-muted">Лиды не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            <div class="border-t border-crm-border px-3 py-2">
                {{ $leads->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
