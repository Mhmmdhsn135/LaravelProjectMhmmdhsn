@extends('layouts.admin')
@section('content')
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">سفارشات</h1>

    <form method="GET" class="mb-4 flex gap-2">
        <select name="status" class="input-fantasy max-w-xs">
            <option value="">همه</option>
            <option value="pending" @selected(request('status') === 'pending')>در انتظار</option>
            <option value="paid" @selected(request('status') === 'paid')>پرداخت‌شده</option>
            <option value="sent" @selected(request('status') === 'sent')>ارسال‌شده</option>
            <option value="canceled" @selected(request('status') === 'canceled')>لغو‌شده</option>
        </select>
        <button class="btn-fantasy text-sm">فیلتر</button>
    </form>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#a2d2ff]/40">
            <tr>
                <th class="p-3 text-right">#</th>
                <th class="p-3 text-right">نام گیرنده</th>
                <th class="p-3 text-right">مبلغ کل</th>
                <th class="p-3 text-right">روش ارسال</th>
                <th class="p-3 text-right">هزینه ارسال</th>
                <th class="p-3 text-right">وضعیت</th>
                <th class="p-3 text-right">عملیات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($orders as $o)
                <tr class="border-t hover:bg-[#ffc8dd]/20">
                    <td class="p-3">{{ $o->id }}</td>
                    <td class="p-3 font-bold">{{ $o->customer_name ?? $o->user->name ?? '-' }}</td>
                    <td class="p-3">{{ number_format($o->total_amount) }}</td>
                    <td class="p-3">{{ $o->shipping_method === 'tipax' ? 'تیپاکس' : 'پست پیشتاز' }}</td>
                    <td class="p-3">{{ number_format($o->shipping_cost ?? 0) }} ت</td>
                    <td class="p-3">
                    <span class="px-2 py-1 rounded-full text-xs
                        @if($o->status === 'paid') bg-green-100 text-green-700
                        @elseif($o->status === 'pending') bg-yellow-100 text-yellow-700
                        @elseif($o->status === 'sent') bg-blue-100 text-blue-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ $o->status }}
                    </span>
                    </td>
                    <td class="p-3"><a href="{{ route('admin.orders.show', $o) }}" class="text-[#669bbc] font-bold">مشاهده</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-8 text-center text-gray-400">سفارشی نیست.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
