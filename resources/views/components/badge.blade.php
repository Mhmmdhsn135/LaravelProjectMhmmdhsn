@props([
    'color' => 'brand', // brand, green, red, yellow, gray
    'text' => null,
])

@php
    $colors = [
        'brand' => 'bg-brand-100 text-brand-700',
        'green' => 'bg-green-100 text-green-700',
        'red' => 'bg-red-100 text-red-700',
        'yellow' => 'bg-yellow-100 text-yellow-700',
        'gray' => 'bg-gray-100 text-gray-700',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . ($colors[$color] ?? $colors['brand'])]) }}>
    {{ $text ?? $slot }}
</span>
