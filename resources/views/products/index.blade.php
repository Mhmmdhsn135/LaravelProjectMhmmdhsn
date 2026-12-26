<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-black mb-6" style="color: #669bbc;"> فروشگاه</h1>

        {{-- محصولات (تمام‌عرض بدون فیلتر) --}}
        <div>
            @if($products->isEmpty())
                <div class="card-fantasy text-center py-12">
                    <div class="text-6xl mb-4">🔍</div>
                    <p class="text-gray-500">محصولی یافت نشد.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="card-fantasy overflow-hidden group flex flex-col">
                            <a href="{{ route('products.show', $product) }}" class="aspect-square rounded-2xl overflow-hidden mb-3 flex items-center justify-center" style="background: linear-gradient(135deg, #EBD8EF40, #F8EAF340);">
                                @if($product->primary_image_url)
                                    <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                @else
                                    <span class="text-6xl">🎁</span>
                                @endif
                            </a>
                            <p class="text-xs mb-1" style="color: #669bbc;">{{ $product->category->name ?? '' }}</p>
                            <a href="{{ route('products.show', $product) }}" class="font-bold text-lg mb-2 truncate hover:text-[#669bbc]">{{ $product->name }}</a>
                            <div class="mt-auto flex justify-between items-center">
                                <div>
                                    <span class="font-black text-lg" style="color: #669bbc;">{{ number_format($product->price) }}</span>
                                    <span class="text-xs"> تومان</span>
                                </div>
                                <form method="POST" action="{{ route('cart.add', $product) }}">
                                    @csrf
                                    <button class="btn-fantasy text-xs py-2 px-4" @disabled($product->stock < 1)>
                                        {{ $product->stock < 1 ? 'ناموجود' : 'افزودن 🛒' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
