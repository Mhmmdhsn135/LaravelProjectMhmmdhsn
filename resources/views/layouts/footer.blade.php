<footer class="mt-16 bg-white border-t border-[#DCC6E4]/40">
    <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8 text-sm" style="color: #2d3047;">
        <div>
            <h3 class="font-black text-lg mb-3" style="color: #669bbc;">🎈 {{ \App\Models\Setting::get('site_name', 'فانتزی‌فروشی') }}</h3>
            <p class="leading-7 text-gray-600">{{ \App\Models\Setting::get('footer_about', '') }}</p>
        </div>
        <div>
            <h3 class="font-bold mb-3">راهنمای خرید</h3>
            <ul class="space-y-2 text-gray-600">
                <li><a href="{{ route('pages.how-to-order') }}" class="hover:text-[#669bbc]">نحوه ثبت سفارش</a></li>
                <li><a href="{{ route('pages.shipping') }}" class="hover:text-[#669bbc]">شرایط ارسال</a></li>
                <li><a href="{{ route('pages.returns') }}" class="hover:text-[#669bbc]">مرجوعی و بازگشت</a></li>
                <li><a href="{{ route('pages.faq') }}" class="hover:text-[#669bbc]">سوالات متداول</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold mb-3">تماس با ما</h3>
            <ul class="space-y-2 text-gray-600">
                <li>📞 <span class="no-format">{{ \App\Models\Setting::get('footer_phone', '') }}</span></li>
                <li>✉️ {{ \App\Models\Setting::get('footer_email', '') }}</li>
                <li>📍 {{ \App\Models\Setting::get('footer_address', '') }}</li>
            </ul>
        </div>
        <div>
            <h3 class="font-bold mb-3">شبکه‌های اجتماعی</h3>
            <div class="flex gap-3 text-2xl">
                @if(\App\Models\Setting::get('footer_instagram'))<a href="{{ \App\Models\Setting::get('footer_instagram') }}">📷</a>@endif
                @if(\App\Models\Setting::get('footer_telegram'))<a href="{{ \App\Models\Setting::get('footer_telegram') }}">💬</a>@endif
                @if(\App\Models\Setting::get('footer_whatsapp'))<a href="{{ \App\Models\Setting::get('footer_whatsapp') }}">📱</a>@endif
            </div>
        </div>
    </div>
    <div class="text-center py-4 text-xs text-gray-500 border-t border-[#DCC6E4]/40">
        {{ \App\Models\Setting::get('footer_copyright', '') }}
    </div>
</footer>
