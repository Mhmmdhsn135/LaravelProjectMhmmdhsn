@props(['product'])

<article class="group bg-white rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300">
    <a href="{{ route('products.show', $product) }}" class="block relative overflow-hidden aspect-square bg-gray-50">
        @if($product->primary_image_url)
            <img src="{{ $product->primary_image_url }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center text-6xl">🎁</div>
        @endif

        {{-- برچسب ناموجود / کم‌موجود --}}
        @if($product->stock < 1)
            <span class="absolute top-3 right-3 text-xs font-bold px-2 py-1 rounded bg-red-500 text-white">ناموجود</span>
        @elseif($product->stock < 5)
            <span class="absolute top-3 right-3 text-xs font-bold px-2 py-1 rounded bg-orange-400 text-white">
                تنها {{ $product->stock }} عدد
            </span>
        @endif

        {{-- برچسب درصد تخفیف --}}
        @if($product->discount_percent > 0)
            <span class="absolute top-3 left-3 text-xs font-bold px-2 py-1 rounded text-white" style="background: #edafb8;">
                {{ $product->discount_percent }}% تخفیف
            </span>
        @endif
    </a>

    <div class="p-4 flex flex-col">
        <p class="text-xs text-gray-400 mb-1">{{ $product->category->name ?? '' }}</p>

        <h3 class="text-sm font-bold text-gray-800 mb-2 truncate">
            <a href="{{ route('products.show', $product) }}" class="hover:text-[#669bbc] transition-colors">
                {{ $product->name }}
            </a>
        </h3>

        <div class="mt-auto flex justify-between items-center">
            <div class="flex flex-col">
                @if($product->discount_price && $product->discount_price < $product->price)
                    <div class="flex items-center gap-1">
                        <span class="font-black text-lg" style="color: #669bbc;">{{ number_format($product->final_price) }}</span>
                        <span class="text-[10px] text-gray-500">تومان</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="text-xs text-gray-400 line-through">{{ number_format($product->price) }}</span>
                        <span class="text-[10px] font-bold text-white px-1.5 py-0.5 rounded" style="background: #edafb8;">
                            {{ $product->discount_percent }}%
                        </span>
                    </div>
                @else
                    <div class="flex items-center gap-1">
                        <span class="font-black text-lg" style="color: #669bbc;">{{ number_format($product->price) }}</span>
                        <span class="text-[10px] text-gray-500">تومان</span>
                    </div>
                @endif
            </div>

            {{-- دکمه سبد خرید --}}
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <button type="submit"
                        class="w-8 h-8 flex items-center justify-center rounded-full text-white transition-colors hover:opacity-90"
                        style="background: #669bbc;"
                    @disabled($product->stock < 1)>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</article>
