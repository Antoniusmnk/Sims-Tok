@props([
    'label',
    'value',
    'tone' => 'default', // default, amber, red, green
])

@php
    $valueColor = match ($tone) {
        'amber' => 'text-amber-700',
        'red' => 'text-red-600',
        'green' => 'text-emerald-700',
        default => 'text-slate-900',
    };
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)] sim-card-hover">
    <div class="text-xs font-medium text-slate-500">{{ $label }}</div>
    <div class="mt-2 text-2xl sm:text-[26px] font-bold tracking-tight {{ $valueColor }}">
        {{ $value }}
    </div>
</div>
