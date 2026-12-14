<header class="bg-white shadow-sm sticky top-0 z-40">
    {{-- ردیف اصلی هدر --}}
    <div class="container mx-auto px-4 py-3">
        <div class="flex items-center gap-4">

            {{-- لوگو --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                <div class="w-10 h-10 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center text-white font-bold text-lg font-display">پ</div>
                <div class="hidden sm:block">
                    <div class="font-bold text-lg font-display text-brand-700">پویش شاپ</div>
                    <div class="text-[10px] text-gray-500 -mt-0.5">فروشگاه اینترنتی</div>
                </div>
            </a>

            {{-- جستجو --}}
            <form action="{{ route('products.index') }}" method="GET" class="flex-1 max-w-2xl">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="جستجو در محصولات..."
                           class="w-full bg-gray-100 border border-gray-200 rounded-xl py-2.5 pr-4 pl-12 text-sm focus:bg-white focus:border-brand-400 focus:ring-2 focus:ring-brand-100 outline-none transition">
                    <button type="submit" class="absolute left-2 top-1/2 -translate-y-1/2 p-1.5 text-gray-500 hover:text-brand-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </form>

            {{-- اکشن‌ها --}}
            <div class="flex items-center gap-2 shrink-0">
                {{-- ورود / حساب کاربری --}}
                @auth
                    <div class="relative group">
                        <button class="flex items-center gap-2 px-3 py-2 rounded-xl border border-gray-200 hover:border-brand-400 hover:text-brand-600 transition text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="hidden md:inline">{{ auth()->user()->name ?? 'حساب من' }}</span>
                        </button>
                        <div class="absolute left-0 mt-1 w-48 bg-white border border-gray-200 rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm hover:bg-gray-50 rounded-t-xl">داشبورد</a>
                            <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">سفارش‌های من</a>
                            <a href="{{ route('wallet.index') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">کیف پول</a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">پروفایل</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full text-right px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-b-xl">خروج</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl border border-gray-200 hover:border-brand-400 hover:text-brand-600 transition text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        <span class="hidden md:inline">ورود / ثبت‌نام</span>
                    </a>
                @endauth

                {{-- سبد خرید --}}
                <a href="{{ route('cart.index') }}" class="relative flex items-center gap-2 px-3 py-2 rounded-xl bg-brand-600 text-white hover:bg-brand-700 transition text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span class="hidden md:inline">سبد خرید</span>
                    @php
                        $cartCount = auth()->check() ? (auth()->user()->cartItems()->sum('quantity') ?? 0) : 0;
                    @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -left-1 bg-accent-500 text-white text-[10px] w-5 h-5 rounded-full flex items-center justify-center num">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    {{-- منوی دسته‌بندی --}}
    <nav class="border-t border-gray-100 bg-white">
        <div class="container mx-auto px-4">
            <ul class="flex items-center gap-1 overflow-x-auto text-sm py-1">
                <li>
                    <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition whitespace-nowrap">
                        صفحه اصلی
                    </a>
                </li>
                @php $navCategories = \App\Models\Category::whereNull('parent_id')->with('children')->take(8)->get(); @endphp
                @foreach($navCategories as $cat)
                    <li class="relative group">
                        <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
                           class="block px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition whitespace-nowrap flex items-center gap-1">
                            {{ $cat->name }}
                            @if($cat->children->count())
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            @endif
                        </a>
                        @if($cat->children->count())
                            <div class="absolute right-0 top-full mt-1 w-56 bg-white border border-gray-200 rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition z-50">
                                @foreach($cat->children as $child)
                                    <a href="{{ route('products.index', ['category' => $child->slug]) }}"
                                       class="block px-4 py-2 text-sm hover:bg-brand-50 hover:text-brand-700 first:rounded-t-xl last:rounded-b-xl">
                                        {{ $child->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </li>
                @endforeach
                <li>
                    <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-lg hover:bg-brand-50 hover:text-brand-700 transition whitespace-nowrap">
                        همه محصولات
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</header>
