@props(['tone' => 'slate'])

@php
    $classes = match ($tone) {
        'teal' => 'border-teal-200 bg-teal-50 text-teal-800',
        'blue' => 'border-sky-200 bg-sky-50 text-sky-800',
        'green' => 'border-green-200 bg-green-50 text-green-800',
        'red' => 'border-red-200 bg-red-50 text-red-800',
        'amber', 'orange' => 'border-amber-200 bg-amber-50 text-amber-800',
        default => 'border-slate-200 bg-slate-50 text-slate-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-semibold {$classes}"]) }}>
    {{ $slot }}
</span>
