<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">💳 تکمیل سفارش</h1>

        @if(session('error'))
            <div class="mb-4 p-4 rounded-2xl bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="space-y-6">
            @csrf

            {{-- آدرس --}}
            <div class="card-fantasy space-y-4">
                <h2 class="font-black text-xl" style="color: #669bbc;">📍 آدرس تحویل</h2>
                <textarea name="address" rows="3" class="input-fantasy" placeholder="آدرس کامل پستی..." required>{{ old('address') }}</textarea>
                @error('address') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- روش پرداخت --}}
            <div class="card-fantasy space-y-3">
                <h2 class="font-black text-xl" style="color: #669bbc;">💳 روش پرداخت</h2>

                <label class="flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer hover:bg-[#ffc8dd]/20" style="border-color: #a2d2ff;">
                    <input type="radio" name="payment_method" value="wallet" checked>
                    <div class="flex-1">
                        <p class="font-bold">💰 کیف پول</p>
                        <p class="text-xs text-gray-500">موجودی: {{ number_format(auth()->user()->wallet_balance) }} تومان</p>
                    </div>
                </label>

                <label class="flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer hover:bg-[#a2d2ff]/20" style="border-color: #a2d2ff;">
                    <input type="radio" name="payment_method" value="online">
                    <div class="flex-1">
                        <p class="font-bold">🌐 درگاه پرداخت آنلاین</p>
                        <p class="text-xs text-gray-500">درگاه شبیه‌سازی‌شده (پرداخت فوری)</p>
                    </div>
                </label>
            </div>

            {{-- خلاصه --}}
            <div class="card-fantasy">
                <h2 class="font-black text-xl mb-4" style="color: #669bbc;">📦 خلاصه سفارش</h2>
                @foreach($items as $item)
                    <div class="flex justify-between text-sm border-b py-2">
                        <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                        <span>{{ number_format($item->product->price * $item->quantity) }} ت</span>
                    </div>
                @endforeach
                <div class="flex justify-between pt-3 font-black text-lg">
                    <span>جمع کل</span>
                    <span style="color: #669bbc;">{{ number_format($total) }} ت</span>
                </div>
            </div>

            <button class="btn-fantasy w-full text-lg">ثبت نهایی سفارش 🎉</button>
        </form>
    </div>
</x-app-layout>
