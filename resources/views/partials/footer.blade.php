<footer class="site-footer border-top mt-12 bg-white">
    <div class="container-fluid py-12 px-4 max-w-[1400px] mx-auto">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            {{-- برند --}}
            <div>
                <h3 class="text-2xl font-bold mb-4 flex items-center gap-2" style="color: #669bbc;">
                    <span>🎈</span>
                    {{ \App\Models\Setting::get('site_name', 'فانتزی‌فروشی') }}
                </h3>
                <p class="text-sm text-gray-600 leading-loose">
                    {{ \App\Models\Setting::get('footer_about', 'فروشگاه هدیه‌های فانتزی و لوازم‌التحریر شاد.') }}
                </p>
            </div>

            {{-- راهنمای خرید --}}
            <div>
                <h4 class="text-base font-bold mb-4" style="color: #2d3047;">راهنمای خرید</h4>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li><a href="#" class="hover:text-[#669bbc] transition">نحوه ثبت سفارش</a></li>
                    <li><a href="#" class="hover:text-[#669bbc] transition">شرایط ارسال</a></li>
                    <li><a href="#" class="hover:text-[#669bbc] transition">مرجوعی و بازگشت</a></li>
                    <li><a href="#" class="hover:text-[#669bbc] transition">سوالات متداول</a></li>
                </ul>
            </div>

            {{-- تماس با ما --}}
            <div>
                <h4 class="text-base font-bold mb-4" style="color: #2d3047;">تماس با ما</h4>
                <ul class="space-y-2 text-sm text-gray-600">
                    {{-- شماره تلفن با کلاس no-format تا سه‌رقمی جدا نشود --}}
                    <li>📞 <span class="no-format">{{ \App\Models\Setting::get('footer_phone', '') }}</span></li>
                    <li>✉️ {{ \App\Models\Setting::get('footer_email', '') }}</li>
                    <li class="leading-7">📍 {{ \App\Models\Setting::get('footer_address', '') }}</li>
                </ul>
            </div>

            {{-- شبکه‌های اجتماعی --}}
            <div>
                <h4 class="text-base font-bold mb-4" style="color: #2d3047;">شبکه‌های اجتماعی</h4>
                <div class="flex gap-4 text-2xl">
                    @if(\App\Models\Setting::get('footer_instagram'))
                        <a href="{{ \App\Models\Setting::get('footer_instagram') }}" class="hover:opacity-80 transition">📷</a>
                    @endif
                    @if(\App\Models\Setting::get('footer_telegram'))
                        <a href="{{ \App\Models\Setting::get('footer_telegram') }}" class="hover:opacity-80 transition">💬</a>
                    @endif
                    @if(\App\Models\Setting::get('footer_whatsapp'))
                        <a href="{{ \App\Models\Setting::get('footer_whatsapp') }}" class="hover:opacity-80 transition">📱</a>
                    @endif
                </div>
            </div>

        </div>

        <div class="border-t border-gray-200 mt-8 pt-6 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'لوازم و التحریر پویش') }} — تمام حقوق محفوظ است.
        </div>

    </div>
</footer>
