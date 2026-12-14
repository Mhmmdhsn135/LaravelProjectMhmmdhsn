<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">🛒 سبد خرید</h1>

        @if(session('success'))
            <div class="mb-4 p-4 rounded-2xl bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 rounded-2xl bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        @if($items->isEmpty())
            <div class="card-fantasy text-center py-12">
                <div class="text-6xl mb-4">🛍️</div>
                <p class="text-gray-500 mb-6">سبد خرید شما خالی است.</p>
                <a href="{{ route('products.index') }}" class="btn-fantasy">شروع خرید</a>
            </div>
        @else
            <div class="grid md:grid-cols-3 gap-6">
                {{-- لیست --}}
                <div class="md:col-span-2 space-y-4">
                    @foreach($items as $item)
                        <div class="card-fantasy flex items-center gap-4">
                            <div class="w-20 h-20 rounded-xl overflow-hidden flex items-center justify-center" style="background: linear-gradient(135deg, #a2d2ff40, #ffc8dd40);">
                                @if($item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-3xl">🎁</span>
                                @endif
                            </div>
                            <div class="flex-1">
                                <a href="{{ route('products.show', $item->product) }}" class="font-bold hover:text-[#669bbc]">{{ $item->product->name }}</a>
                                <p class="text-xs text-gray-500">{{ $item->product->category->name ?? '' }}</p>
                                <p class="font-black mt-1" style="color: #669bbc;">{{ number_format($item->product->price) }} ت</p>
                            </div>
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-1">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99" class="w-16 text-center border-2 rounded-full py-1 outline-none" style="border-color: #a2d2ff;" onchange="this.form.submit()">
                            </form>
                            <form method="POST" action="{{ route('cart.remove', $item) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-500 text-sm font-bold">حذف</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                {{-- جمع --}}
                <div class="card-fantasy h-fit">
                    <h3 class="font-black text-lg mb-4">خلاصه سفارش</h3>
                    <div class="flex justify-between mb-2 text-sm">
                        <span>تعداد اقلام</span>
                        <span>{{ $items->sum('quantity') }}</span>
                    </div>
                    <div class="flex justify-between mb-2 text-sm">
                        <span>جمع کل</span>
                        <span class="font-black" style="color: #669bbc;">{{ number_format($total) }} ت</span>
                    </div>
                    <hr class="my-3">
                    <a href="{{ route('checkout.index') }}" class="btn-fantasy w-full text-center block">ادامه و پرداخت</a>
                    <a href="{{ route('products.index') }}" class="block text-center text-xs link-fantasy mt-3">ادامه خرید</a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
