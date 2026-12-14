@extends('layouts.admin')
@section('content')
    <h1 class="text-3xl font-black mb-8" style="color: #669bbc;">داشبورد</h1>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">کاربران</p><p class="text-3xl font-black" style="color:#669bbc;">{{ $stats['users'] }}</p></div>
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">محصولات</p><p class="text-3xl font-black" style="color:#669bbc;">{{ $stats['products'] }}</p></div>
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">سفارشات</p><p class="text-3xl font-black" style="color:#669bbc;">{{ $stats['orders'] }}</p></div>
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">درآمد</p><p class="text-2xl font-black" style="color:#669bbc;">{{ number_format($stats['revenue']) }} ت</p></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">سفارشات پرداخت‌شده</p><p class="text-2xl font-black">{{ $stats['orders_paid'] }}</p></div>
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">موجودی کل کیف پول‌ها</p><p class="text-2xl font-black">{{ number_format($stats['wallet_total']) }} ت</p></div>
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">محصولات کم‌موجود</p><p class="text-2xl font-black text-red-500">{{ $stats['low_stock'] }}</p></div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl p-5 shadow">
            <h3 class="font-bold mb-3">آخرین سفارشات</h3>
            @forelse($recentOrders as $o)
                <div class="flex justify-between border-b py-2 text-sm"><span>#{{ $o->id }} — {{ $o->user->name ?? '-' }}</span><span>{{ number_format($o->total_amount) }} ت</span></div>
            @empty
                <p class="text-gray-400 text-sm">سفارشی نیست.</p>
            @endforelse
        </div>
        <div class="bg-white rounded-3xl p-5 shadow">
            <h3 class="font-bold mb-3">آخرین کاربران</h3>
            @forelse($recentUsers as $u)
                <div class="flex justify-between border-b py-2 text-sm"><span>{{ $u->name }}</span><span class="text-gray-400">{{ $u->email }}</span></div>
            @empty
                <p class="text-gray-400 text-sm">کاربری نیست.</p>
            @endforelse
        </div>
    </div>
@endsection
