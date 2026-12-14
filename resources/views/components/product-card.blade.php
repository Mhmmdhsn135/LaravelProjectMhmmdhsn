@props([
    'product',
    'showAddToCart' => true,
])

@php
    // تشخیص ستون تخفیف به‌صورت امن (هر کدام از این نام‌ها که وجود داشت)
    $discountValue = null;
    foreach (['discount_price', 'sale_price', 'discount'] as $col) {
        if (isset($product->{$col}) && $product->{$col} > 0 && $product->{$col} < $product->price) {
            $discountValue = $product->{$col};
            break;
        }
    }

    $hasDiscount = $discountValue !== null;
    $finalPrice = $hasDiscount ? $discountValue : $product->price;
    $discountPercent = $hasDiscount && $product->price > 0
        ? round((($product->price - $discountValue) / $product->price) * 100)
        : 0;

    $image = ($product->image ?? null)
        ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image))
        : asset('images/placeholder.png');

    $inStock = ($product->stock ?? 0) > 0;
@endphp

<article class="product-card bg-white rounded-2xl overflow-hidden border border-gray-100 flex flex-col">
    <a href="{{ route('products.show', $product) }}" class="block relative aspect-square bg-gray-50 overflow-hidden">
        <img src="{{ $image }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition duration-300" loading="lazy"
             onerror="this.src='{{ asset('images/placeholder.png') }}'">
        @if($hasDiscount)
            <span class="absolute top-2 right-2 bg-accent-500 text-white text-xs font-bold px-2 py-1 rounded-lg num">{{ $discountPercent }}٪</span>
        @endif
        @if(!$inStock)
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <span class="bg-white text-gray-800 text-sm font-bold px-4 py-2 rounded-lg">ناموجود</span>
            </div>
        @endif
    </a>

    <div class="p-3 flex-1 flex flex-col">
        <a href="{{ route('products.show', $product) }}" class="text-sm text-gray-800 line-clamp-2 hover:text-brand-600 transition min-h-[2.5rem]">
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-3">
            @if($hasDiscount)
                <div class="flex items-center gap-2 text-xs text-gray-400">
                    <span class="line-through num">{{ number_format($product->price) }}</span>
                </div>
            @endif
            <div class="flex items-center justify-between mt-1">
                <div class="font-bold text-brand-700 num">
                    {{ number_format($finalPrice) }}
                    <span class="text-xs font-normal text-gray-500">تومان</span>
                </div>
                @if($showAddToCart && $inStock)
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-9 h-9 rounded-lg bg-brand-50 text-brand-600 hover:bg-brand-600 hover:text-white transition flex items-center justify-center" title="افزودن به سبد">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</article>
