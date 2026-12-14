@props([
    'title' => 'موردی یافت نشد',
    'description' => null,
    'icon' => 'inbox',
    'actionText' => null,
    'actionLink' => null,
])

@php
    $icons = [
        'inbox' => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4',
        'search' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
        'cart' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z',
    ];
@endphp

<div class="flex flex-col items-center justify-center py-16 px-4 text-center">
    <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mb-4">
        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icons[$icon] ?? $icons['inbox'] }}"/>
        </svg>
    </div>
    <h3 class="text-lg font-bold text-gray-700 font-display">{{ $title }}</h3>
    @if($description)
        <p class="text-sm text-gray-500 mt-2 max-w-md">{{ $description }}</p>
    @endif
    @if($actionText && $actionLink)
        <a href="{{ $actionLink }}" class="mt-4 px-5 py-2 bg-brand-600 text-white text-sm rounded-xl hover:bg-brand-700 transition">
            {{ $actionText }}
        </a>
    @endif
</div>
