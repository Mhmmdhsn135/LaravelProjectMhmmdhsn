<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">💰 کیف پول</h1>

        @if(session('success'))
            <div class="mb-4 p-4 rounded-2xl bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div class="card-fantasy text-center">
                <p class="text-sm text-gray-500 mb-2">موجودی فعلی</p>
                <p class="text-4xl font-black" style="color: #669bbc;">{{ number_format($wallet->balance) }} <span class="text-lg">تومان</span></p>
            </div>

            <div class="card-fantasy">
                <h3 class="font-black mb-3">شارژ کیف پول</h3>
                <form method="POST" action="{{ route('wallet.charge') }}" class="space-y-3">
                    @csrf
                    <input type="number" name="amount" min="1000" step="1000" placeholder="مبلغ به تومان" class="input-fantasy" required>
                    <p class="text-xs text-gray-500">💡 درگاه پرداخت شبیه‌سازی‌شده است. مبلغ مستقیم شارژ می‌شود.</p>
                    <button class="btn-fantasy w-full">شارژ سریع</button>
                </form>
            </div>
        </div>

        <div class="card-fantasy">
            <h3 class="font-black text-xl mb-4">📜 تاریخچه تراکنش‌ها</h3>
            @if($transactions->isEmpty())
                <p class="text-center text-gray-500 py-6">هنوز تراکنشی ثبت نشده.</p>
            @else
                <table class="w-full text-sm">
                    <thead>
                    <tr class="text-gray-500 border-b">
                        <th class="text-right p-2">تاریخ</th>
                        <th class="text-right p-2">مبلغ</th>
                        <th class="text-right p-2">نوع</th>
                        <th class="text-right p-2">توضیحات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transactions as $t)
                        <tr class="border-b">
                            <td class="p-2">{{ $t->created_at->format('Y-m-d H:i') }}</td>
                            <td class="p-2 font-bold {{ $t->type === 'deposit' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $t->type === 'deposit' ? '+' : '−' }} {{ number_format($t->amount) }}
                            </td>
                            <td class="p-2">{{ $t->type === 'deposit' ? 'شارژ' : 'برداشت' }}</td>
                            <td class="p-2 text-gray-500">{{ $t->description }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
            <div class="mt-4">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>
