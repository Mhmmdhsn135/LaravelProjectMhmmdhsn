<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl" style="color: #669bbc;">
            👋 خوش آمدی، {{ auth()->user()->name }}!
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 space-y-6">

        {{-- کارت‌های خلاصه --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- کیف پول --}}
            <div class="card-fantasy">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-sm text-gray-500">💰 موجودی کیف پول</p>
                    <a href="#" class="text-xs link-fantasy">شارژ</a>
                </div>
                <p class="text-3xl font-black" style="color: #669bbc;">
                    {{ number_format(auth()->user()->wallet_balance) }}
                    <span class="text-sm">تومان</span>
                </p>
            </div>

            {{-- تعداد سفارشات --}}
            <div class="card-fantasy">
                <p class="text-sm text-gray-500 mb-2">📦 سفارشات</p>
                <p class="text-3xl font-black" style="color: #669bbc;">
                    {{ auth()->user()->orders()->count() }}
                </p>
                <a href="#" class="text-xs link-fantasy">مشاهده همه →</a>
            </div>

            {{-- علاقه‌مندی‌ها --}}
            <div class="card-fantasy">
                <p class="text-sm text-gray-500 mb-2">❤️ علاقه‌مندی‌ها</p>
                <p class="text-3xl font-black" style="color: #669bbc;">0</p>
                <a href="#" class="text-xs link-fantasy">مشاهده →</a>
            </div>
        </div>

        {{-- سفارشات اخیر --}}
        <div class="card-fantasy">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-black text-xl" style="color: #669bbc;">📦 آخرین سفارشات</h3>
                <a href="#" class="link-fantasy text-sm">مشاهده همه →</a>
            </div>

            @php $orders = auth()->user()->orders()->latest()->take(5)->get(); @endphp

            @if($orders->isEmpty())
                <div class="text-center py-8">
                    <div class="text-5xl mb-3">🛍️</div>
                    <p class="text-gray-500 mb-4">هنوز سفارشی ثبت نکرده‌اید.</p>
                    <a href="{{ route('home') }}" class="btn-fantasy text-sm">شروع خرید</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                        <tr class="text-gray-500 border-b">
                            <th class="text-right p-2">#</th>
                            <th class="text-right p-2">تاریخ</th>
                            <th class="text-right p-2">مبلغ</th>
                            <th class="text-right p-2">وضعیت</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($orders as $order)
                            <tr class="border-b hover:bg-[#ffc8dd]/10">
                                <td class="p-2 font-bold">#{{ $order->id }}</td>
                                <td class="p-2">{{ $order->created_at->format('Y-m-d') }}</td>
                                <td class="p-2">{{ number_format($order->total_amount) }} ت</td>
                                <td class="p-2">
                                        <span class="px-2 py-1 rounded-full text-xs
                                            @if($order->status === 'paid') bg-green-100 text-green-700
                                            @elseif($order->status === 'pending') bg-yellow-100 text-yellow-700
                                            @elseif($order->status === 'sent') bg-blue-100 text-blue-700
                                            @else bg-red-100 text-red-700 @endif">
                                            {{ $order->status }}
                                        </span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- لینک‌های سریع --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('orders.index') }}" class="card-fantasy text-center hover:-translate-y-1 transition">
                <div class="text-3xl mb-2">📦</div>
                <p class="font-bold text-sm">سفارشات من</p>
            </a>
            <a href="#" class="card-fantasy text-center hover:-translate-y-1 transition">
                <div class="text-3xl mb-2">❤️</div>
                <p class="font-bold text-sm">علاقه‌مندی‌ها</p>
            </a>
            <a href="{{ route('wallet.index') }}" class="card-fantasy text-center hover:-translate-y-1 transition">
                <div class="text-3xl mb-2">💰</div>
                <p class="font-bold text-sm">کیف پول</p>
            </a>
            {{-- 👇 گزینه «تنظیمات حساب» حذف شد یا به جای دیگری اشاره کرد --}}
            <a href="{{ route('cart.index') }}" class="card-fantasy text-center hover:-translate-y-1 transition">
                <div class="text-3xl mb-2">🛒</div>
                <p class="font-bold text-sm">سبد خرید</p>
            </a>
        </div>

        {{-- اگر ادمین بود، لینک پنل ادمین --}}
        @if(auth()->user()->is_admin)
            <div class="rounded-3xl p-6 shadow-lg" style="background: linear-gradient(135deg, #a2d2ff, #ffc8dd);">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="font-black text-lg" style="color: #2d3047;">🔧 شما مدیر سایت هستید</h3>
                        <p class="text-sm" style="color: #2d3047;">به پنل مدیریت بروید و سایت را کنترل کنید.</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="btn-fantasy">ورود به پنل ادمین</a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
