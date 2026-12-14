<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">📦 سفارشات من</h1>

        @forelse($orders as $order)
            <div class="card-fantasy mb-4">
                <div class="flex justify-between items-center mb-3">
                    <div>
                        <p class="font-black">سفارش #{{ $order->id }}</p>
                        <p class="text-xs text-gray-500">{{ $order->created_at->format('Y-m-d H:i') }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold
                        @if($order->status === 'paid') bg-green-100 text-green-700
                        @elseif($order->status === 'pending') bg-yellow-100 text-yellow-700
                        @elseif($order->status === 'sent') bg-blue-100 text-blue-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ $order->status }}
                    </span>
                </div>
                @foreach($order->items as $item)
                    <div class="flex justify-between text-sm border-t py-1">
                        <span>{{ $item->product->name ?? '-' }} × {{ $item->quantity }}</span>
                        <span>{{ number_format($item->price * $item->quantity) }} ت</span>
                    </div>
                @endforeach
                <div class="flex justify-between pt-2 font-black">
                    <span>جمع</span><span style="color: #669bbc;">{{ number_format($order->total_amount) }} ت</span>
                </div>
            </div>
        @empty
            <div class="card-fantasy text-center py-12">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-500 mb-6">هنوز سفارشی ثبت نکرده‌اید.</p>
                <a href="{{ route('products.index') }}" class="btn-fantasy">شروع خرید</a>
            </div>
        @endforelse

        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
