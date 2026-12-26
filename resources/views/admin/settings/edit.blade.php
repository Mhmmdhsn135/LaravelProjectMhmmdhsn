@extends('layouts.admin')
@section('content')
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">تنظیمات سایت</h1>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6 max-w-4xl">
        @csrf

        {{-- هویت سایت --}}
        <div class="bg-white rounded-3xl shadow p-6 space-y-4">
            <h2 class="font-black text-xl" style="color: #669bbc;">🎈 هویت سایت</h2>

            <div>
                <label class="block font-bold mb-1">نام سایت</label>
                <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="input-fantasy">
            </div>

            <div>
                <label class="block font-bold mb-1">شعار سایت</label>
                <input type="text" name="site_slogan" value="{{ $settings['site_slogan'] ?? '' }}" class="input-fantasy">
            </div>

            <div>
                <label class="block font-bold mb-1">لوگو</label>
                @if(!empty($settings['site_logo']))
                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="w-24 h-24 rounded-2xl object-cover mb-2">
                @endif
                <input type="file" name="site_logo" accept="image/*" class="input-fantasy">
            </div>
        </div>

        {{-- نوار اطلاع‌رسانی --}}
        <div class="bg-white rounded-3xl shadow p-6 space-y-4">
            <h2 class="font-black text-xl" style="color: #669bbc;">📢 نوار اطلاع‌رسانی</h2>

            <div>
                <label class="block font-bold mb-1">متن</label>
                <input type="text" name="topbar_text" value="{{ $settings['topbar_text'] ?? '' }}" class="input-fantasy">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1">رنگ پس‌زمینه</label>
                    <input type="color" name="topbar_bg" value="{{ $settings['topbar_bg'] ?? '#ffc8dd' }}" class="w-full h-12 rounded-2xl">
                </div>
                <div>
                    <label class="block font-bold mb-1">رنگ متن</label>
                    <input type="color" name="topbar_color" value="{{ $settings['topbar_color'] ?? '#2d3047' }}" class="w-full h-12 rounded-2xl">
                </div>
            </div>
        </div>

        {{-- هزینه‌های ارسال --}}
        <div class="bg-white rounded-3xl shadow p-6 space-y-4">
            <h2 class="font-black text-xl" style="color: #669bbc;">🚚 هزینه‌های ارسال</h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1">هزینه پست پیشتاز (تومان)</label>
                    <input type="number" name="shipping_express_cost"
                           value="{{ $settings['shipping_express_cost'] ?? 50000 }}"
                           class="input-fantasy" min="0">
                </div>
                <div>
                    <label class="block font-bold mb-1">هزینه تیپاکس (تومان)</label>
                    <input type="number" name="shipping_tipax_cost"
                           value="{{ $settings['shipping_tipax_cost'] ?? 80000 }}"
                           class="input-fantasy" min="0">
                </div>
            </div>
        </div>

        {{-- بنر اصلی (Hero) --}}
        <div class="bg-white rounded-3xl shadow p-6 space-y-4">
            <h2 class="font-black text-xl" style="color: #669bbc;">🖼️ بنر اصلی (Hero)</h2>

            <div>
                <label class="block font-bold mb-1">عنوان</label>
                <input type="text" name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" class="input-fantasy">
            </div>

            <div>
                <label class="block font-bold mb-1">زیرعنوان</label>
                <input type="text" name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? '' }}" class="input-fantasy">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1">متن دکمه</label>
                    <input type="text" name="hero_button_text" value="{{ $settings['hero_button_text'] ?? '' }}" class="input-fantasy">
                </div>
                <div>
                    <label class="block font-bold mb-1">لینک دکمه</label>
                    <input type="text" name="hero_button_link" value="{{ $settings['hero_button_link'] ?? '' }}" class="input-fantasy" placeholder="مثلاً /products">
                    <p class="text-xs text-gray-500 mt-1">آدرس نسبی وارد کنید. مثلاً <code>/products</code></p>
                </div>
            </div>

            <div>
                <label class="block font-bold mb-1">تصویر بنر</label>
                @if(!empty($settings['hero_image']))
                    <img src="{{ asset('storage/' . $settings['hero_image']) }}" class="w-40 h-40 rounded-2xl object-cover mb-2">
                @endif
                <input type="file" name="hero_image" accept="image/*" class="input-fantasy">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1">گرادیانت شروع</label>
                    <input type="color" name="hero_bg_from" value="{{ $settings['hero_bg_from'] ?? '#ffc8dd' }}" class="w-full h-12 rounded-2xl">
                </div>
                <div>
                    <label class="block font-bold mb-1">گرادیانت پایان</label>
                    <input type="color" name="hero_bg_to" value="{{ $settings['hero_bg_to'] ?? '#a2d2ff' }}" class="w-full h-12 rounded-2xl">
                </div>
            </div>
        </div>

        {{-- بنر تخفیف --}}
        <div class="bg-white rounded-3xl shadow p-6 space-y-4">
            <div class="flex items-center gap-3">
                <h2 class="font-black text-xl" style="color: #669bbc;">🎉 بنر تخفیف</h2>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="promo_enabled" value="1" @checked(($settings['promo_enabled'] ?? '0') === '1') class="rounded">
                    فعال
                </label>
            </div>

            <div>
                <label class="block font-bold mb-1">عنوان</label>
                <input type="text" name="promo_title" value="{{ $settings['promo_title'] ?? '' }}" class="input-fantasy">
            </div>

            <div>
                <label class="block font-bold mb-1">متن</label>
                <input type="text" name="promo_text" value="{{ $settings['promo_text'] ?? '' }}" class="input-fantasy">
            </div>

            <div>
                <label class="block font-bold mb-1">لینک دکمه (آدرس صفحه مقصد)</label>
                <input type="text" name="promo_button_link" value="{{ $settings['promo_button_link'] ?? '' }}" class="input-fantasy" placeholder="مثلاً /discounts یا /products?sort=cheapest">
                <p class="text-xs text-gray-500 mt-1">آدرس نسبی وارد کنید. مثلاً <code>/products</code></p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1">رنگ شروع</label>
                    <input type="color" name="promo_bg_from" value="{{ $settings['promo_bg_from'] ?? '#edafb8' }}" class="w-full h-12 rounded-2xl">
                </div>
                <div>
                    <label class="block font-bold mb-1">رنگ پایان</label>
                    <input type="color" name="promo_bg_to" value="{{ $settings['promo_bg_to'] ?? '#ffc8dd' }}" class="w-full h-12 rounded-2xl">
                </div>
            </div>
        </div>

        {{-- درباره ما --}}
        <div class="bg-white rounded-3xl shadow p-6 space-y-4">
            <h2 class="font-black text-xl" style="color: #669bbc;">🌈 درباره ما</h2>

            <div>
                <label class="block font-bold mb-1">عنوان</label>
                <input type="text" name="about_title" value="{{ $settings['about_title'] ?? '' }}" class="input-fantasy">
            </div>

            <div>
                <label class="block font-bold mb-1">متن</label>
                <textarea name="about_text" rows="4" class="input-fantasy">{{ $settings['about_text'] ?? '' }}</textarea>
            </div>

            <div>
                <label class="block font-bold mb-1">تصویر</label>
                @if(!empty($settings['about_image']))
                    <img src="{{ asset('storage/' . $settings['about_image']) }}" class="w-40 h-40 rounded-2xl object-cover mb-2">
                @endif
                <input type="file" name="about_image" accept="image/*" class="input-fantasy">
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold mb-1">ویژگی ۱</label>
                    <input type="text" name="about_feature_1" value="{{ $settings['about_feature_1'] ?? '' }}" class="input-fantasy">
                </div>
                <div>
                    <label class="block font-bold mb-1">ویژگی ۲</label>
                    <input type="text" name="about_feature_2" value="{{ $settings['about_feature_2'] ?? '' }}" class="input-fantasy">
                </div>
                <div>
                    <label class="block font-bold mb-1">ویژگی ۳</label>
                    <input type="text" name="about_feature_3" value="{{ $settings['about_feature_3'] ?? '' }}" class="input-fantasy">
                </div>
            </div>
        </div>

        {{-- فوتر --}}
        <div class="bg-white rounded-3xl shadow p-6 space-y-4">
            <h2 class="font-black text-xl" style="color: #669bbc;">🔗 فوتر</h2>

            <div>
                <label class="block font-bold mb-1">متن درباره فروشگاه</label>
                <textarea name="footer_about" rows="2" class="input-fantasy">{{ $settings['footer_about'] ?? '' }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1">تلفن</label>
                    <input type="text" name="footer_phone" value="{{ $settings['footer_phone'] ?? '' }}" class="input-fantasy">
                </div>
                <div>
                    <label class="block font-bold mb-1">ایمیل</label>
                    <input type="text" name="footer_email" value="{{ $settings['footer_email'] ?? '' }}" class="input-fantasy">
                </div>
            </div>

            <div>
                <label class="block font-bold mb-1">آدرس</label>
                <input type="text" name="footer_address" value="{{ $settings['footer_address'] ?? '' }}" class="input-fantasy">
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold mb-1">اینستاگرام</label>
                    <input type="text" name="footer_instagram" value="{{ $settings['footer_instagram'] ?? '' }}" class="input-fantasy">
                </div>
                <div>
                    <label class="block font-bold mb-1">تلگرام</label>
                    <input type="text" name="footer_telegram" value="{{ $settings['footer_telegram'] ?? '' }}" class="input-fantasy">
                </div>
                <div>
                    <label class="block font-bold mb-1">واتساپ</label>
                    <input type="text" name="footer_whatsapp" value="{{ $settings['footer_whatsapp'] ?? '' }}" class="input-fantasy">
                </div>
            </div>

            <div>
                <label class="block font-bold mb-1">کپی‌رایت</label>
                <input type="text" name="footer_copyright" value="{{ $settings['footer_copyright'] ?? '' }}" class="input-fantasy">
            </div>
        </div>

        <button class="btn-fantasy">💾 ذخیره تنظیمات</button>
    </form>
@endsection
