<header class="sticky top-0 z-50">
    {{-- نوار اطلاع‌رسانی --}}
    <div class="text-center py-2 text-sm font-bold"
         style="background: {{ \App\Models\Setting::get('topbar_bg', '#EBD8EF') }}; color: {{ \App\Models\Setting::get('topbar_color', '#2d3047') }};">
        {{ \App\Models\Setting::get('topbar_text', '') }}
    </div>

    {{-- هدر سفید --}}
    <div class="bg-white border-b border-[#DCC6E4]/40">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
            {{-- لوگو --}}
            <a href="{{ route('home') }}" class="text-2xl font-black whitespace-nowrap flex items-center gap-2" style="color: #669bbc;">
                @if(\App\Models\Setting::get('site_logo'))
                    <img src="{{ asset('storage/' . \App\Models\Setting::get('site_logo')) }}" class="w-10 h-10 rounded-full object-cover">
                @else
                    🎈
                @endif
                {{ \App\Models\Setting::get('site_name', 'فانتزی‌فروشی') }}
            </a>

            {{-- جستجو --}}
            <form action="{{ route('products.index') }}" method="GET" class="flex-1 max-w-lg hidden md:block">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="جستجوی محصول..." class="w-full rounded-full border border-[#DCC6E4] py-2 pr-4 pl-10 text-sm outline-none focus:border-[#669bbc]">
                    <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-[#669bbc]">🔍</button>
                </div>
            </form>

            {{-- آیکون‌ها --}}
            <div class="flex items-center gap-4 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="font-bold hover:text-[#669bbc]">حساب من</a>
                    <a href="{{ route('wallet.index') }}" class="font-bold hover:text-[#669bbc]">💰</a>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="text-xs px-3 py-1.5 rounded-full text-white" style="background: #669bbc;">ادمین</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="text-red-500 font-bold">خروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs px-4 py-2 rounded-full text-white font-bold" style="background: #669bbc;">ورود / ثبت‌نام</a>
                @endauth

                {{-- سبد --}}
                <a href="{{ route('cart.index') }}" class="relative text-xl">
                    🛒
                    <span class="absolute -top-1 -right-2 bg-[#669bbc] text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                        {{ \App\Models\Cart::count() }}
                    </span>
                </a>
            </div>
        </div>
    </div>

    {{-- نوار منوی اصلی --}}
    <nav style="background: #EBD8EF;" x-data="{ mobileMenu: false, openCat: null }">
        <div class="max-w-7xl mx-auto px-4">
            {{-- دکمه منوی موبایل --}}
            <div class="flex items-center justify-between py-2 md:hidden">
                <span class="font-bold text-sm" style="color: #2d3047;">منوی دسته‌بندی</span>
                <button @click="mobileMenu = !mobileMenu" class="focus:outline-none text-xl text-[#669bbc]">
                    <span x-show="!mobileMenu">☰</span>
                    <span x-show="mobileMenu" x-cloak>✕</span>
                </button>
            </div>

            {{-- منوی دسکتاپ --}}
            <div class="hidden md:flex gap-6 py-2 text-sm font-bold items-center" style="color: #2d3047;">
                <a href="{{ route('home') }}" class="hover:text-[#669bbc] whitespace-nowrap">خانه</a>
                <a href="{{ route('products.index') }}" class="hover:text-[#669bbc] whitespace-nowrap">همه محصولات</a>

                {{-- دسته‌بندی کالاها (مگا منو) --}}
                <div class="relative group" x-data="{ activeCat: {{ \App\Models\Category::whereNull('parent_id')->first()->id ?? 'null' }} }">
                    <button class="hover:text-[#669bbc] whitespace-nowrap flex items-center gap-1 focus:outline-none py-2">
                        📂 دسته‌بندی کالاها
                        <span class="text-[10px]">▼</span>
                    </button>

                    {{-- کادر مگا منو --}}
                    <div class="absolute top-full right-0 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-[100] w-[700px] max-w-[95vw]">
                        <div class="bg-white rounded-2xl shadow-2xl border border-[#DCC6E4]/40 flex overflow-hidden h-[400px]">

                            {{-- ستون راست: دسته‌های مادر --}}
                            <div class="w-1/3 bg-[#F8F3EC] border-l border-gray-100 overflow-y-auto py-2">
                                @foreach(\App\Models\Category::whereNull('parent_id')->with('children')->take(8)->get() as $cat)
                                    <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                                       @mouseenter="activeCat = {{ $cat->id }}"
                                       class="block px-4 py-3 text-sm font-bold transition-colors"
                                       :class="activeCat === {{ $cat->id }} ? 'bg-white text-[#669bbc]' : 'text-gray-700 hover:bg-white hover:text-[#669bbc]'">
                                        {{ $cat->name }}
                                    </a>
                                @endforeach
                            </div>

                            {{-- ستون چپ: زیرگروه‌ها بر اساس دسته فعال --}}
                            <div class="w-2/3 p-6 overflow-y-auto">
                                @foreach(\App\Models\Category::whereNull('parent_id')->with('children')->take(8)->get() as $cat)
                                    <div x-show="activeCat === {{ $cat->id }}" x-cloak>
                                        @if($cat->children->isNotEmpty())
                                            <div class="grid grid-cols-2 gap-4">
                                                @foreach($cat->children as $child)
                                                    <a href="{{ route('products.index', ['category' => $child->slug]) }}"
                                                       class="block p-2 rounded-lg hover:bg-[#F8EAF3] text-sm text-gray-600">
                                                        {{ $child->name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-gray-400 text-sm">زیرگروهی ثبت نشده است.</p>
                                        @endif
                                    </div>
                                @endforeach

                                {{-- لینک مشاهده همه --}}
                                <div class="mt-4 pt-4 border-t border-gray-100 text-center">
                                    <a href="{{ route('products.index') }}" class="text-sm font-bold text-[#669bbc] hover:underline">
                                        مشاهده همه محصولات
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- لینک تخفیف‌ها با مسیر جدید --}}
                <a href="{{ route('products.discounts') }}" class="text-[#edafb8] hover:text-[#669bbc] whitespace-nowrap">تخفیف‌ها 🔥</a>
            </div>

            {{-- منوی موبایل (آکاردئونی) --}}
            <div x-show="mobileMenu" x-cloak class="md:hidden pb-4 space-y-2">
                <a href="{{ route('home') }}" class="block py-2 border-b border-white/20 font-bold">خانه</a>
                <a href="{{ route('products.index') }}" class="block py-2 border-b border-white/20 font-bold">همه محصولات</a>
                <a href="{{ route('products.discounts') }}" class="block py-2 border-b border-white/20 font-bold text-[#edafb8]">تخفیف‌ها 🔥</a>

                @foreach(\App\Models\Category::whereNull('parent_id')->with('children')->take(8)->get() as $cat)
                    <div>
                        <button @click="openCat = (openCat === {{ $cat->id }} ? null : {{ $cat->id }})"
                                class="w-full flex justify-between items-center py-2 border-b border-white/20 font-bold focus:outline-none">
                            {{ $cat->name }}
                            @if($cat->children->isNotEmpty())
                                <span class="text-xs transition-transform" :class="{'rotate-180': openCat === {{ $cat->id }}}">▼</span>
                            @endif
                        </button>
                        @if($cat->children->isNotEmpty())
                            <div x-show="openCat === {{ $cat->id }}" x-collapse class="pr-4 py-2 space-y-1">
                                @foreach($cat->children as $child)
                                    <a href="{{ route('products.index', ['category' => $child->slug]) }}" class="block py-1 text-sm text-gray-600">
                                        - {{ $child->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </nav>
</header>
