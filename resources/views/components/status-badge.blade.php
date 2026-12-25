@props(['status'])

@php
    $colors = [
        'green' => 'bg-green-100 text-green-800',
        'blue' => 'bg-blue-100 text-blue-800',
        'amber' => 'bg-amber-100 text-amber-800',
        'purple' => 'bg-purple-100 text-purple-800',
        'red' => 'bg-red-100 text-red-800',
        'gray' => 'bg-gray-100 text-gray-800',
    ];
    $classes = $colors[$status->badgeColor()] ?? $colors['gray'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {$classes}"]) }}>
    {{ $status->label() }}
</span>
