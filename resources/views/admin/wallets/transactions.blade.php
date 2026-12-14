@extends('layouts.admin')
@section('content')
    <a href="{{ route('admin.wallets.index') }}" class="text-[#669bbc] font-bold mb-4 inline-block">← بازگشت</a>
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">تراکنش‌های {{ $wallet->user->name ?? '-' }}</h1>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#a2d2ff]/40">
            <tr><th class="p-3 text-right">مبلغ</th><th class="p-3 text-right">نوع</th><th class="p-3 text-right">توضیحات</th><th class="p-3 text-right">تاریخ</th></tr>
            </thead>
            <tbody>
            @forelse($transactions as $t)
                <tr class="border-t">
                    <td class="p-3 font-bold">{{ number_format($t->amount) }}</td>
                    <td class="p-3">{{ $t->type === 'deposit' ? 'شارژ' : 'برداشت' }}</td>
                    <td class="p-3">{{ $t->description }}</td>
                    <td class="p-3 text-gray-500">{{ $t->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-8 text-center text-gray-400">تراکنشی نیست.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $transactions->links() }}</div>
@endsection
