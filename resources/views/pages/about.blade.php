<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">درباره ما</h1>
        <div class="card-fantasy leading-8 text-gray-700 space-y-4">
            <p>{{ \App\Models\Setting::get('about_text', 'ما یک فروشگاه فانتزی هستیم که با عشق، هدیه‌های شاد و لوازم‌التحریر رنگارنگ را برای شما انتخاب می‌کنیم.') }}</p>
            <ul class="space-y-2 text-sm">
                <li>✅ {{ \App\Models\Setting::get('about_feature_1', 'ارسال سریع') }}</li>
                <li>✅ {{ \App\Models\Setting::get('about_feature_2', 'ضمانت بازگشت کالا') }}</li>
                <li>✅ {{ \App\Models\Setting::get('about_feature_3', 'پشتیبانی ۷ روز هفته') }}</li>
            </ul>
        </div>
    </div>
</x-app-layout>
