@extends('layouts.admin')
@section('content')
    <a href="{{ route('admin.orders.index') }}" class="text-[#669bbc] font-bold mb-4 inline-block">← بازگشت</a>
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">سفارش #{{ $order->id }}</h1>

    <div class="grid md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-3xl p-5 shadow">
            <p class="text-sm text-gray-500">نام گیرنده</p>
            <p class="font-bold">{{ $order->customer_name ?? $order->user->name ?? '-' }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow">
            <p class="text-sm text-gray-500">شماره تماس</p>
            <p class="font-bold">{{ $order->customer_phone ?? '-' }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow">
            <p class="text-sm text-gray-500">روش ارسال</p>
            <p class="font-bold">{{ $order->shipping_method === 'tipax' ? 'تیپاکس' : 'پست پیشتاز' }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow">
            <p class="text-sm text-gray-500">کد پستی</p>
            <p class="font-bold">{{ $order->postal_code ?? '-' }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow">
            <p class="text-sm text-gray-500">پلاک</p>
            <p class="font-bold">{{ $order->plaque ?? '-' }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow">
            <p class="text-sm text-gray-500">آدرس</p>
            <p class="font-bold">{{ $order->address ?? '-' }}</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow p-6 mb-6">
        <h3 class="font-bold mb-3">وضعیت سفارش</h3>
        <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="flex gap-2">
            @csrf @method('PATCH')
            <select name="status" class="border rounded-lg p-2 text-sm">
                @foreach(['pending','paid','sent','canceled'] as $s)
                    <option value="{{ $s }}" @selected($order->status === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button class="btn-fantasy text-xs">به‌روزرسانی</button>
        </form>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <h3 class="font-bold mb-3">اقلام سفارش</h3>
        @foreach($order->items as $item)
            <div class="flex justify-between border-b py-2 text-sm">
                <span>{{ $item->product->name ?? '-' }} × {{ $item->quantity }}</span>
                <span>{{ number_format($item->price * $item->quantity) }} ت</span>
            </div>
        @endforeach

        <div class="flex justify-between border-b py-2 text-sm">
            <span>هزینه ارسال ({{ $order->shipping_method === 'tipax' ? 'تیپاکس' : 'پست پیشتاز' }})</span>
            <span>{{ number_format($order->shipping_cost ?? 0) }} ت</span>
        </div>

        <div class="flex justify-between pt-3 font-black text-lg">
            <span>جمع کل</span>
            <span>{{ number_format($order->total_amount) }} ت</span>
        </div>
    </div>
@endsection
