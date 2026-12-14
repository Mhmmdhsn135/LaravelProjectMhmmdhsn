<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 py-16 text-center">
        <div class="card-fantasy py-12">
            <div class="text-7xl mb-4">🎉</div>
            <h1 class="text-3xl font-black mb-3" style="color: #669bbc;">سفارش شما ثبت شد!</h1>
            <p class="text-gray-600 mb-8">از خرید شما سپاسگزاریم. به‌زودی سفارش شما ارسال می‌شود.</p>
            <div class="flex gap-3 justify-center">
                <a href="{{ route('orders.index') }}" class="btn-fantasy">مشاهده سفارشات</a>
                <a href="{{ route('home') }}" class="btn-fantasy-outline">بازگشت به خانه</a>
            </div>
        </div>
    </div>
</x-app-layout>
