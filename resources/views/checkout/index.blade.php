<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">💳 تکمیل سفارش</h1>

        @if(session('error'))
            <div class="mb-4 p-4 rounded-2xl bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="space-y-6" x-data="checkoutData()">
            @csrf

            {{-- اطلاعات گیرنده --}}
            <div class="card-fantasy space-y-4">
                <h2 class="font-black text-xl" style="color: #669bbc;">📍 اطلاعات گیرنده</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold mb-1">نام و نام خانوادگی</label>
                        <input type="text" name="customer_name"
                               value="{{ old('customer_name', auth()->user()->name != 'کاربر مهمان' ? auth()->user()->name : '') }}"
                               class="input-fantasy" placeholder="مثلاً: محمدحسن شاکری" required>
                        @error('customer_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-bold mb-1">شماره تماس</label>
                        <input type="text" name="customer_phone"
                               value="{{ old('customer_phone', auth()->user()->mobile) }}"
                               class="input-fantasy" placeholder="09123456789" required>
                        @error('customer_phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block font-bold mb-1">آدرس کامل پستی</label>
                    <textarea name="address" rows="3" class="input-fantasy" placeholder="استان، شهر، خیابان..." required>{{ old('address') }}</textarea>
                    @error('address') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold mb-1">کد پستی</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                               class="input-fantasy" placeholder="مثلاً 1234567890" required>
                        @error('postal_code') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-bold mb-1">پلاک</label>
                        <input type="text" name="plaque" value="{{ old('plaque') }}"
                               class="input-fantasy" placeholder="مثلاً ۱۲" required>
                        @error('plaque') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- روش ارسال --}}
            <div class="card-fantasy space-y-3">
                <h2 class="font-black text-xl" style="color: #669bbc;">🚚 روش ارسال</h2>

                <label class="flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer hover:bg-[#ffc8dd]/20" style="border-color: #a2d2ff;">
                    <input type="radio" name="shipping_method" value="express" x-model="shipping" required>
                    <div class="flex-1">
                        <p class="font-bold">📮 پست پیشتاز</p>
                        <p class="text-xs text-gray-500">ارسال به سراسر کشور (۲ تا ۴ روز کاری)</p>
                    </div>
                    <span class="font-bold text-[#669bbc]" x-text="expressCost.toLocaleString() + ' ت'"></span>
                </label>

                <label class="flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer hover:bg-[#a2d2ff]/20" style="border-color: #a2d2ff;">
                    <input type="radio" name="shipping_method" value="tipax" x-model="shipping" required>
                    <div class="flex-1">
                        <p class="font-bold">📦 تیپاکس</p>
                        <p class="text-xs text-gray-500">ارسال سریع و مطمئن</p>
                    </div>
                    <span class="font-bold text-[#669bbc]" x-text="tipaxCost.toLocaleString() + ' ت'"></span>
                </label>
            </div>

            {{-- روش پرداخت --}}
            <div class="card-fantasy space-y-3">
                <h2 class="font-black text-xl" style="color: #669bbc;">💳 روش پرداخت</h2>

                <label class="flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer hover:bg-[#ffc8dd]/20" style="border-color: #a2d2ff;">
                    <input type="radio" name="payment_method" value="wallet" checked required>
                    <div class="flex-1">
                        <p class="font-bold">💰 کیف پول</p>
                        <p class="text-xs text-gray-500">موجودی: {{ number_format(auth()->user()->wallet_balance) }} تومان</p>
                    </div>
                </label>

                <label class="flex items-center gap-3 p-4 rounded-2xl border-2 cursor-pointer hover:bg-[#a2d2ff]/20" style="border-color: #a2d2ff;">
                    <input type="radio" name="payment_method" value="online" required>
                    <div class="flex-1">
                        <p class="font-bold">🌐 درگاه پرداخت آنلاین</p>
                        <p class="text-xs text-gray-500">درگاه شبیه‌سازی‌شده (پرداخت فوری)</p>
                    </div>
                </label>
            </div>

            {{-- خلاصه سفارش --}}
            <div class="card-fantasy">
                <h2 class="font-black text-xl mb-4" style="color: #669bbc;">📦 خلاصه سفارش</h2>

                @foreach($items as $item)
                    <div class="flex justify-between text-sm border-b py-2">
                        <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                        <span>{{ number_format($item->product->price * $item->quantity) }} ت</span>
                    </div>
                @endforeach


                {{-- هزینه ارسال (داینامیک) --}}
                <div class="flex justify-between text-sm border-b py-2">
                    <span>هزینه ارسال (<span x-text="shippingLabel"></span>)</span>
                    <span x-text="shippingCost.toLocaleString() + ' ت'"></span>
                </div>

                {{-- جمع کل --}}
                <div class="flex justify-between pt-3 font-black text-lg">
                    <span>جمع کل</span>
                    <span style="color: #669bbc;" x-text="grandTotal.toLocaleString() + ' ت'"></span>
                </div>
            </div>

            <button class="btn-fantasy w-full text-lg">ثبت نهایی سفارش 🎉</button>
        </form>
    </div>

    <script>
        function checkoutData() {
            return {
                shipping: '{{ old('shipping_method', 'express') }}',
                expressCost: {{ (int) \App\Models\Setting::get('shipping_express_cost', 50000) }},
                tipaxCost: {{ (int) \App\Models\Setting::get('shipping_tipax_cost', 80000) }},
                itemsTotal: {{ (int) $itemsTotal }},

                get shippingCost() {
                    return this.shipping === 'tipax' ? this.tipaxCost : this.expressCost;
                },

                get shippingLabel() {
                    return this.shipping === 'tipax' ? 'تیپاکس' : 'پست پیشتاز';
                },

                get grandTotal() {
                    return this.itemsTotal + this.shippingCost;
                }
            }
        }
    </script>
</x-app-layout>
