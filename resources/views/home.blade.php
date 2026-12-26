<x-app-layout>
    {{-- ۱. بنر اصلی (اسلایدر از بنرهای ادمین) --}}
    <section class="max-w-7xl mx-auto px-4 py-8">
        @php
            $banners = \App\Models\Banner::where('is_active', true)->orderBy('sort_order')->get();
        @endphp

        @if($banners->isNotEmpty())
            <div class="relative rounded-3xl overflow-hidden shadow-xl">
                <div id="hero-slider" class="relative h-80 md:h-[28rem]">
                    @foreach($banners as $i => $b)
                        <div class="hero-slide absolute inset-0 transition-opacity duration-700 {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}">
                            <img src="{{ $b->url }}" alt="{{ $b->title ?? 'بنر' }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-l from-black/40 via-black/10 to-transparent flex flex-col justify-center items-start text-right p-8 md:p-16">
                                @if($b->title)<h2 class="text-3xl md:text-5xl font-black text-white mb-3 drop-shadow-lg">{{ $b->title }}</h2>@endif
                                @if($b->subtitle)<p class="text-white/90 mb-6 text-lg drop-shadow">{{ $b->subtitle }}</p>@endif
                                @if($b->button_text && $b->link)
                                    <a href="{{ $b->link }}" class="btn-fantasy">{{ $b->button_text }}</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($banners->count() > 1)
                    <button onclick="prevSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full w-11 h-11 font-black text-xl shadow-lg">‹</button>
                    <button onclick="nextSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full w-11 h-11 font-black text-xl shadow-lg">›</button>
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                        @foreach($banners as $i => $b)
                            <button onclick="showSlide({{ $i }})" class="hero-dot w-3 h-3 rounded-full {{ $i === 0 ? 'bg-white' : 'bg-white/50' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
            @if($banners->count() > 1)
                <script>
                    let currentSlide = 0;
                    const slides = document.querySelectorAll('.hero-slide');
                    const dots = document.querySelectorAll('.hero-dot');
                    function showSlide(i) {
                        slides.forEach((s, idx) => { s.classList.toggle('opacity-0', idx !== i); s.classList.toggle('opacity-100', idx === i); });
                        dots.forEach((d, idx) => { d.classList.toggle('bg-white', idx === i); d.classList.toggle('bg-white/50', idx !== i); });
                        currentSlide = i;
                    }
                    function nextSlide() { showSlide((currentSlide + 1) % slides.length); }
                    function prevSlide() { showSlide((currentSlide - 1 + slides.length) % slides.length); }
                    setInterval(nextSlide, 5000);
                </script>
            @endif
        @else
            <div class="rounded-3xl overflow-hidden shadow-xl grid md:grid-cols-2" style="background: linear-gradient(135deg, #9d9b9e, #F8EAF3);">
                <div class="p-10 flex flex-col justify-center">
                    <span class="badge-fantasy mb-3 w-fit">✨ پیشنهاد ویژه</span>
                    <h1 class="text-4xl md:text-5xl font-black mb-4 leading-tight" style="color: #2d3047;">{{ \App\Models\Setting::get('hero_title', 'تراول ماگ های فانتزی') }}</h1>
                    <p class="mb-6 text-lg" style="color: #2d3047;">{{ \App\Models\Setting::get('hero_subtitle', '') }}</p>
                    <a href="{{ \App\Models\Setting::get('hero_button_link', route('products.index')) }}" class="btn-fantasy">{{ \App\Models\Setting::get('hero_button_text', 'همین حالا خرید کنید') }}</a>
                </div>
                <div class="hidden md:flex items-center justify-center p-8">
                    @if(\App\Models\Setting::get('hero_image'))
                        <img src="{{ asset('storage/' . \App\Models\Setting::get('hero_image')) }}" class="max-h-64 rounded-3xl">
                    @else
                        <div class="text-[10rem]">🎁</div>
                    @endif
                </div>
            </div>
        @endif
    </section>

    {{-- ۲. نوار مزایا (از تصویر اول) --}}
    <section class="max-w-7xl mx-auto px-4 py-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="card-fantasy text-center py-4">
                <div class="text-3xl mb-2">🚚</div>
                <p class="font-bold text-sm">ارسال سریع</p>
                <p class="text-xs text-gray-500">به سراسر کشور</p>
            </div>
            <div class="card-fantasy text-center py-4">
                <div class="text-3xl mb-2">🔄</div>
                <p class="font-bold text-sm">بازگشت کالا</p>
                <p class="text-xs text-gray-500">تا ۷ روز</p>
            </div>
            <div class="card-fantasy text-center py-4">
                <div class="text-3xl mb-2">✅</div>
                <p class="font-bold text-sm">ضمانت اصالت</p>
                <p class="text-xs text-gray-500">۱۰۰٪ تضمینی</p>
            </div>
            <div class="card-fantasy text-center py-4">
                <div class="text-3xl mb-2">💬</div>
                <p class="font-bold text-sm">پشتیبانی</p>
                <p class="text-xs text-gray-500">۷ روز هفته</p>
            </div>
        </div>
    </section>

    {{-- ۳. دسته‌بندی‌ها --}}
{{--    <section class="max-w-7xl mx-auto px-4 py-8">--}}
{{--        <div class="flex justify-between items-center mb-6">--}}
{{--            <h2 class="section-title">دسته‌بندی‌ها</h2>--}}
{{--            <a href="{{ route('products.index') }}" class="link-fantasy text-sm">مشاهده همه →</a>--}}
{{--        </div>--}}
{{--        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">--}}
{{--            @foreach($categories as $cat)--}}
{{--                <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="card-fantasy text-center hover:-translate-y-1 transition">--}}
{{--                    <div class="text-4xl mb-2">🎨</div>--}}
{{--                    <p class="font-bold text-sm">{{ $cat->name }}</p>--}}
{{--                </a>--}}
{{--            @endforeach--}}
{{--        </div>--}}
{{--    </section>--}}


    {{-- ۴. محصولات جدید --}}
    <section class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="section-title">محصولات جدید</h2>
            <a href="{{ route('products.index') }}" class="link-fantasy text-sm">مشاهده همه →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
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
            @empty
                <p class="col-span-full text-center text-gray-400 py-10">هنوز محصولی ثبت نشده است.</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    </section>

    {{-- ۵. بنر تخفیف --}}
    @if(\App\Models\Setting::get('promo_enabled', '0') === '1')
        <section class="max-w-7xl mx-auto px-4 py-8">
            <div class="rounded-3xl p-8 md:p-12 text-center shadow-lg" style="background: linear-gradient(135deg, #DCC6E4, #F8EAF3);">
                <h2 class="text-3xl font-black mb-3" style="color: #2d3047;">{{ \App\Models\Setting::get('promo_title', '') }}</h2>
                <p class="mb-6" style="color: #2d3047;">{{ \App\Models\Setting::get('promo_text', '') }}</p>
                <a href="{{ \App\Models\Setting::get('promo_button_link', route('products.index')) }}" class="btn-fantasy">
                    مشاهده محصولات
                </a>
            </div>
        </section>
    @endif
    <section class="max-w-7xl mx-auto px-4 py-8">
        @php
            $banners = \App\Models\Banner::where('is_active', true)->orderBy('sort_order')->get();
        @endphp

        @if($banners->isNotEmpty())
            <div class="relative rounded-3xl overflow-hidden shadow-xl">
                <div id="hero-slider" class="relative h-80 md:h-[28rem]">
                    @foreach($banners as $i => $b)
                        <div class="hero-slide absolute inset-0 transition-opacity duration-700 {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}">
                            <img src="{{ $b->url }}" alt="{{ $b->title ?? 'بنر' }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-l from-black/40 via-black/10 to-transparent flex flex-col justify-center items-start text-right p-8 md:p-16">
                                @if($b->title)<h2 class="text-3xl md:text-5xl font-black text-white mb-3 drop-shadow-lg">{{ $b->title }}</h2>@endif
                                @if($b->subtitle)<p class="text-white/90 mb-6 text-lg drop-shadow">{{ $b->subtitle }}</p>@endif
                                @if($b->button_text && $b->link)
                                    <a href="{{ $b->link }}" class="btn-fantasy">{{ $b->button_text }}</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($banners->count() > 1)
                    <button onclick="prevSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full w-11 h-11 font-black text-xl shadow-lg">‹</button>
                    <button onclick="nextSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full w-11 h-11 font-black text-xl shadow-lg">›</button>
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                        @foreach($banners as $i => $b)
                            <button onclick="showSlide({{ $i }})" class="hero-dot w-3 h-3 rounded-full {{ $i === 0 ? 'bg-white' : 'bg-white/50' }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
            @if($banners->count() > 1)
                <script>
                    let currentSlide = 0;
                    const slides = document.querySelectorAll('.hero-slide');
                    const dots = document.querySelectorAll('.hero-dot');
                    function showSlide(i) {
                        slides.forEach((s, idx) => { s.classList.toggle('opacity-0', idx !== i); s.classList.toggle('opacity-100', idx === i); });
                        dots.forEach((d, idx) => { d.classList.toggle('bg-white', idx === i); d.classList.toggle('bg-white/50', idx !== i); });
                        currentSlide = i;
                    }
                    function nextSlide() { showSlide((currentSlide + 1) % slides.length); }
                    function prevSlide() { showSlide((currentSlide - 1 + slides.length) % slides.length); }
                    setInterval(nextSlide, 5000);
                </script>
            @endif
        @else
{{--            <div class="rounded-3xl overflow-hidden shadow-xl grid md:grid-cols-2" style="background: linear-gradient(135deg, #EBD8EF, #F8EAF3);">--}}
{{--                <div class="p-10 flex flex-col justify-center">--}}
{{--                    <span class="badge-fantasy mb-3 w-fit">✨ لوازم التحریر</span>--}}
{{--                    <h1 class="text-4xl md:text-5xl font-black mb-4 leading-tight" style="color: #2d3047;">{{ \App\Models\Setting::get('hero_title', 'دنیای رنگارنگ نوشت‌افزار') }}</h1>--}}
{{--                    <p class="mb-6 text-lg" style="color: #2d3047;">{{ \App\Models\Setting::get('hero_subtitle', '') }}</p>--}}
{{--                    <a href="{{ \App\Models\Setting::get('hero_button_link', route('products.index')) }}" class="btn-fantasy">--}}
{{--                        {{ \App\Models\Setting::get('hero_button_text', 'همین حالا خرید کنید') }}--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--                <div class="hidden md:flex items-center justify-center p-8">--}}
{{--                    @if(\App\Models\Setting::get('hero_image'))--}}
{{--                        <img src="{{ asset('storage/' . \App\Models\Setting::get('hero_image')) }}" class="max-h-64 rounded-3xl">--}}
{{--                    @else--}}
{{--                        <div class="text-[10rem]">🎁</div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            </div>--}}
        @endif
    </section>

{{--    --}}{{-- ۶. درباره ما --}}
{{--    <section class="max-w-7xl mx-auto px-4 py-8 grid md:grid-cols-2 gap-8 items-center">--}}
{{--        <div class="card-fantasy p-10 text-center" style="background: linear-gradient(135deg, #EBD8EF, #DCC6E4);">--}}
{{--            @if(\App\Models\Setting::get('about_image'))--}}
{{--                <img src="{{ asset('storage/' . \App\Models\Setting::get('about_image')) }}" class="w-full max-h-64 object-cover rounded-2xl">--}}
{{--            @else--}}
{{--                <div class="text-7xl mb-4">🌈</div>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--        <div>--}}
{{--            <h2 class="section-title">{{ \App\Models\Setting::get('about_title', 'درباره ما') }}</h2>--}}
{{--            <p class="leading-8 mb-4">{{ \App\Models\Setting::get('about_text', '') }}</p>--}}
{{--            <ul class="space-y-2 text-sm">--}}
{{--                <li>✅ {{ \App\Models\Setting::get('about_feature_1', '') }}</li>--}}
{{--                <li>✅ {{ \App\Models\Setting::get('about_feature_2', '') }}</li>--}}
{{--                <li>✅ {{ \App\Models\Setting::get('about_feature_3', '') }}</li>--}}
{{--            </ul>--}}
{{--        </div>--}}
{{--    </section>--}}

{{--    --}}{{-- ۷. نظرات مشتریان --}}
{{--    <section class="max-w-7xl mx-auto px-4 py-8">--}}
{{--        <h2 class="section-title">نظرات مشتریان</h2>--}}
{{--        <div class="grid md:grid-cols-3 gap-4">--}}
{{--            @for($i = 0; $i < 3; $i++)--}}
{{--                <div class="card-fantasy">--}}
{{--                    <div class="text-yellow-400 text-lg mb-2">★★★★★</div>--}}
{{--                    <p class="text-sm mb-4">بسته‌بندی خیلی شاد و مرتب بود. حتماً دوباره خرید می‌کنم!</p>--}}
{{--                    <p class="text-xs font-bold" style="color: #669bbc;">— مشتری راضی</p>--}}
{{--                </div>--}}
{{--            @endfor--}}
{{--        </div>--}}
{{--    </section>--}}

    {{-- ۸. خبرنامه (از تصویر دوم) --}}
    <section class="max-w-7xl mx-auto px-4 py-8">
        <div class="rounded-3xl p-8 md:p-12 text-center shadow-lg" style="background: linear-gradient(135deg, #EBD8EF, #DCC6E4);">
            <h2 class="text-3xl font-black mb-3" style="color: #2d3047;">📬 عضویت در خبرنامه</h2>
            <p class="mb-6" style="color: #2d3047;">از تخفیف‌ها و محصولات جدید باخبر شوید.</p>
            <form class="max-w-md mx-auto flex gap-2">
                <input type="email" placeholder="ایمیل شما" class="flex-1 rounded-full px-4 py-3 text-sm outline-none border border-white">
                <button type="button" class="btn-fantasy text-sm">عضویت</button>
            </form>
        </div>
    </section>
</x-app-layout>
