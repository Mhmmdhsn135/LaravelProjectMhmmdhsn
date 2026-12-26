<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-4 p-4 rounded-2xl bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 rounded-2xl bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        <div class="grid md:grid-cols-2 gap-8">
            {{-- گالری تصاویر --}}
            <div>
                @php $allImages = collect(); @endphp
                @if($product->image_url) @php $allImages->push($product->image_url); @endphp @endif
                @foreach($product->images as $img) @php $allImages->push($img->url); @endphp @endforeach

                <div class="card-fantasy p-6 flex items-center justify-center min-h-[400px]" style="background: linear-gradient(135deg, #a2d2ff40, #ffc8dd40);">
                    @if($allImages->isNotEmpty())
                        <img id="main-image" src="{{ $allImages->first() }}" alt="{{ $product->name }}" class="max-h-[400px] rounded-2xl object-contain transition-opacity duration-300">
                    @else
                        <span class="text-[10rem]">🎁</span>
                    @endif
                </div>

                @if($allImages->count() > 1)
                    <div class="flex gap-2 mt-3 overflow-x-auto pb-1">
                        @foreach($allImages as $i => $url)
                            <img src="{{ $url }}"
                                 onclick="changeMainImage(this)"
                                 data-index="{{ $i }}"
                                 class="thumb-img w-20 h-20 object-cover rounded-xl cursor-pointer border-2 transition {{ $i === 0 ? 'border-[#669bbc]' : 'border-transparent' }} hover:border-[#669bbc]">
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- اطلاعات محصول --}}
            <div>
                <p class="text-sm mb-2" style="color: #669bbc;">{{ $product->category->name ?? '' }}</p>
                <h1 class="text-3xl font-black mb-4">{{ $product->name }}</h1>

                <div class="flex items-center gap-3 mb-6">
                    <span class="text-yellow-400">★★★★★</span>
                    <span class="text-sm text-gray-500">(بدون نظر)</span>
                </div>

                {{-- قیمت (با تخفیف) --}}
                <div class="mb-6">
                    @if($product->discount_price && $product->discount_price < $product->price)
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="text-3xl font-black" style="color: #669bbc;">{{ number_format($product->final_price) }}</span>
                            <span> تومان</span>
                            <span class="text-lg text-gray-400 line-through">{{ number_format($product->price) }}</span>
                            <span class="text-xs font-bold text-white px-2 py-1 rounded" style="background: #edafb8;">
                                {{ $product->discount_percent }}% تخفیف
                            </span>
                        </div>
                    @else
                        <span class="text-3xl font-black" style="color: #669bbc;">{{ number_format($product->price) }}</span>
                        <span> تومان</span>
                    @endif
                </div>

                <div class="mb-6">
                    @if($product->stock > 0)
                        <span class="badge-fantasy bg-green-100 text-green-700">موجود در انبار ({{ $product->stock }})</span>
                    @else
                        <span class="badge-fantasy bg-red-100 text-red-700">ناموجود</span>
                    @endif
                </div>

                @if($product->description)
                    <p class="mb-6 leading-8 text-gray-700">{{ $product->description }}</p>
                @endif

                @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="flex gap-3 items-center mb-6">
                        @csrf
                        <div class="flex items-center border-2 rounded-full overflow-hidden" style="border-color: #a2d2ff;">
                            <button type="button" onclick="this.nextElementSibling.stepDown()" class="px-4 py-2 font-bold">−</button>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-16 text-center py-2 outline-none">
                            <button type="button" onclick="this.previousElementSibling.stepUp()" class="px-4 py-2 font-bold">+</button>
                        </div>
                        <button class="btn-fantasy flex-1">افزودن به سبد 🛒</button>
                    </form>
                @else
                    <button class="btn-fantasy-outline w-full mb-6" disabled>ناموجود</button>
                @endif

                <div class="grid grid-cols-3 gap-2 text-center text-xs">
                    <div class="card-fantasy py-3">🚚<br>ارسال سریع</div>
                    <div class="card-fantasy py-3">✅<br>ضمانت اصالت</div>
                    <div class="card-fantasy py-3">🔄<br>بازگشت کالا</div>
                </div>
            </div>
        </div>

        {{-- محصولات مرتبط --}}
        @if($related->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-2xl font-black mb-6" style="color: #669bbc;">محصولات مرتبط</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($related as $rel)
                        <a href="{{ route('products.show', $rel) }}" class="card-fantasy overflow-hidden group flex flex-col">
                            <div class="h-40 rounded-2xl overflow-hidden mb-3 flex items-center justify-center" style="background: linear-gradient(135deg, #a2d2ff40, #ffc8dd40);">
                                @if($rel->primary_image_url)
                                    <img src="{{ $rel->primary_image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-110 transition">
                                @else
                                    <span class="text-5xl">🎁</span>
                                @endif
                            </div>
                            <h3 class="font-bold text-sm truncate">{{ $rel->name }}</h3>
                            <p class="font-black text-sm mt-1" style="color: #669bbc;">{{ number_format($rel->final_price) }} ت</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    @if($product->images->count() > 0 || $product->image_url)
        <script>
            function changeMainImage(el) {
                const main = document.getElementById('main-image');
                if (!main) return;
                main.style.opacity = '0';
                setTimeout(() => {
                    main.src = el.src;
                    main.style.opacity = '1';
                }, 150);
                document.querySelectorAll('.thumb-img').forEach(t => t.classList.remove('border-[#669bbc]'));
                el.classList.add('border-[#669bbc]');
            }
        </script>
    @endif
</x-app-layout>
