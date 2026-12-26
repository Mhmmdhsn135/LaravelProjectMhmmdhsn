<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-black" style="color: #669bbc;">🔥 تخفیف‌های ویژه</h1>
                <p class="text-sm text-gray-500 mt-1">محصولات با تخفیف‌های شگفت‌انگیز</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-[#669bbc] font-bold text-sm hover:underline">مشاهده همه محصولات →</a>
        </div>

        @if($products->isEmpty())
            <div class="card-fantasy text-center py-12">
                <div class="text-6xl mb-4">😔</div>
                <p class="text-gray-500 mb-6">در حال حاضر محصول تخفیف‌دار موجود نیست.</p>
                <a href="{{ route('products.index') }}" class="btn-fantasy">مشاهده همه محصولات</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        @endif
    </div>
</x-app-layout>
