<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-12">
        <h1 class="text-3xl font-black mb-6" style="color: #669bbc;"> تماس با ما</h1>
        <div class="card-fantasy leading-8 text-gray-700 space-y-4">
            <p>ما همیشه آماده پاسخگویی به شما هستیم:</p>
            <ul class="space-y-2">
                <li>📞 تلفن: <span class="no-format">{{ \App\Models\Setting::get('footer_phone', '') }}</span></li>
                <li>✉️ ایمیل: {{ \App\Models\Setting::get('footer_email', '') }}</li>
                <li>📍 آدرس: {{ \App\Models\Setting::get('footer_address', '') }}</li>
            </ul>
            <p class="text-sm text-gray-500">ساعات پاسخگویی: شنبه تا پنجشنبه، ۹ صبح تا ۶ عصر.</p>
        </div>
    </div>
</x-app-layout>
