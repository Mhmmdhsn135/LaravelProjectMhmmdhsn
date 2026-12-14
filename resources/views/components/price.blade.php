@props([
    'price' => 0,
    'discountPrice' => null,
    'size' => 'md', // sm, md, lg
])

@php
    $hasDiscount = !empty($discountPrice) && $discountPrice < $price;
    $final = $hasDiscount ? $discountPrice : $price;
    $sizes = [
        'sm' => 'text-sm',
        'md' => 'text-base',
        'lg' => 'text-xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<div class="flex flex-col items-end">
    @if($hasDiscount)
        <span class="text-xs text-gray-400 line-through num">{{ number_format($price) }}</span>
    @endif
    <span class="font-bold text-brand-700 num {{ $sizeClass }}">
        {{ number_format($final) }}
        <span class="text-xs font-normal text-gray-500">تومان</span>
    </span>
</div>
