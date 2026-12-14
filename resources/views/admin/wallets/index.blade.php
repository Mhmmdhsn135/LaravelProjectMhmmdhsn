@extends('layouts.admin')
@section('content')
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">کیف پول‌ها</h1>

    <div class="bg-white rounded-3xl p-5 shadow mb-6">
        <p class="text-sm text-gray-500">مجموع موجودی تمام کیف پول‌ها</p>
        <p class="text-3xl font-black" style="color:#669bbc;">{{ number_format($total) }} تومان</p>
    </div>

    <form method="GET" class="mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="جستجوی کاربر..." class="input-fantasy max-w-sm">
    </form>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#a2d2ff]/40">
            <tr><th class="p-3 text-right">کاربر</th><th class="p-3 text-right">موجودی</th><th class="p-3 text-right">عملیات</th></tr>
            </thead>
            <tbody>
            @foreach($wallets as $w)
                <tr class="border-t hover:bg-[#ffc8dd]/20">
                    <td class="p-3 font-bold">{{ $w->user->name ?? '-' }}</td>
                    <td class="p-3">{{ number_format($w->balance) }} ت</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.wallets.transactions', $w) }}" class="text-[#669bbc] font-bold">تراکنش‌ها</a>
                        <form method="POST" action="{{ route('admin.wallets.adjust', $w) }}" class="flex gap-1 items-center">
                            @csrf
                            <input type="number" name="amount" placeholder="مبلغ" class="border rounded-lg p-1 w-24 text-xs" required>
                            <select name="type" class="border rounded-lg p-1 text-xs">
                                <option value="deposit">شارژ</option>
                                <option value="withdraw">برداشت</option>
                            </select>
                            <button class="text-xs text-green-600 font-bold">اعمال</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $wallets->links() }}</div>
@endsection
