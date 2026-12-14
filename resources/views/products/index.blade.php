<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">🛍️ فروشگاه</h1>

        <div class="grid md:grid-cols-4 gap-6">
            {{-- فیلترها --}}
            <aside class="card-fantasy h-fit">
                <h3 class="font-black mb-4">فیلترها</h3>
                <form method="GET" class="space-y-4 text-sm">
                    <div>
                        <label class="block font-bold mb-1">جستجو</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="input-fantasy">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">دسته‌بندی</label>
                        <select name="category" class="input-fantasy">
                            <option value="">همه</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">حداقل قیمت</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" class="input-fantasy">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">حداکثر قیمت</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" class="input-fantasy">
                    </div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="in_stock" value="1" @checked(request('in_stock') === '1')>
                        فقط موجود
                    </label>
                    <div>
                        <label class="block font-bold mb-1">مرتب‌سازی</label>
                        <select name="sort" class="input-fantasy">
                            <option value="newest" @selected(request('sort') === 'newest')>جدیدترین</option>
                            <option value="cheapest" @selected(request('sort') === 'cheapest')>ارزان‌ترین</option>
                            <option value="expensive" @selected(request('sort') === 'expensive')>گران‌ترین</option>
                        </select>
                    </div>
                    <button class="btn-fantasy w-full text-sm">اعمال فیلتر</button>
                    <a href="{{ route('products.index') }}" class="block text-center text-xs link-fantasy">پاک کردن فیلترها</a>
                </form>
            </aside>

            {{-- محصولات --}}
            <div class="md:col-span-3">
                @if($products->isEmpty())
                <div class="card-fantasy text-center py-12">
                    <div class="text-6xl mb-4">🔍</div>
                    <p class="text-gray-500">محصولی با این فیلترها یافت نشد.</p>
                </div>
                @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                    <div class="card-fantasy overflow-hidden group flex flex-col">
                        <a href="{{ route('products.show', $product) }}" class="block h-48 rounded-2xl overflow-hidden mb-3 flex items-center justify-center" style="background: linear-gradient(135deg, #a2d2ff40, #ffc8dd40);">
                            @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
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
    </div>
</x-app-layout>
