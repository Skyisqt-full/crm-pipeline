@props(['label', 'value', 'hint' => null, 'tone' => 'teal'])

@php
    $accent = match ($tone) {
        'green' => 'bg-crm-won',
        'red' => 'bg-crm-lost',
        'amber' => 'bg-crm-warning',
        'blue' => 'bg-crm-steel',
        default => 'bg-crm-primary',
    };
@endphp

<div class="crm-panel p-3">
    <div class="flex items-start justify-between gap-3">
        <div>
            <div class="text-xs font-semibold uppercase text-crm-muted">{{ $label }}</div>
            <div class="mt-1.5 text-xl font-bold text-crm-text">{{ $value }}</div>
            @if ($hint)
                <div class="mt-0.5 text-xs text-crm-muted">{{ $hint }}</div>
            @endif
        </div>
        <div class="h-2.5 w-2.5 rounded-full {{ $accent }}"></div>
    </div>
</div>
