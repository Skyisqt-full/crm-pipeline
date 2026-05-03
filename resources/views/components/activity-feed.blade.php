@props(['activities'])

<div class="space-y-2.5">
    @forelse ($activities as $activity)
        @php
            $actionLabel = match ($activity->action) {
                'lead.created' => 'Лид создан',
                'lead.updated' => 'Лид обновлен',
                'lead.converted' => 'Лид конвертирован',
                'deal.created' => 'Сделка создана',
                'deal.created_from_lead' => 'Сделка создана из лида',
                'deal.updated' => 'Сделка обновлена',
                'deal.stage_changed' => 'Стадия сделки изменена',
                'comment.created' => 'Комментарий добавлен',
                default => 'Событие обновлено',
            };
        @endphp
        <div class="flex gap-2.5">
            <div class="mt-1 h-2 w-2 rounded-full bg-crm-primary"></div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-3">
                    <div class="truncate text-[13px] font-semibold text-crm-text">{{ $actionLabel }}</div>
                    <div class="shrink-0 text-xs text-crm-muted">{{ $activity->created_at->format('d.m.Y H:i') }}</div>
                </div>
                <div class="text-xs text-crm-muted">
                    {{ $activity->user?->name ?? 'Система' }} · {{ $activity->entityLabel() }}
                </div>
            </div>
        </div>
    @empty
        <div class="text-sm text-crm-muted">Пока нет событий.</div>
    @endforelse
</div>
