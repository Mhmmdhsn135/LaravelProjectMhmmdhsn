<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // هویت
            'site_name'          => 'فانتزی‌فروشی',
            'site_logo'          => null, // مسیر عکس
            'site_slogan'        => 'شادترین لحظه‌ها را با ما بسازید',

            // نوار اطلاع‌رسانی بالای هدر
            'topbar_text'        => '✨ ارسال رایگان برای خرید بالای ۵۰۰ هزار تومان | ضمانت بازگشت کالا ✨',
            'topbar_bg'          => '#ffc8dd',
            'topbar_color'       => '#2d3047',

            // بنر اصلی (Hero)
            'hero_title'         => 'دنیای رنگارنگ نوشت‌افزار و هدیه‌های فانتزی',
            'hero_subtitle'      => 'شادترین لحظه‌ها را با ما بسازید.',
            'hero_button_text'   => 'همین حالا خرید کنید',
            'hero_button_link'   => '/shop',
            'hero_image'         => null,
            'hero_bg_from'       => '#ffc8dd',
            'hero_bg_to'         => '#a2d2ff',

            // بنر تخفیف وسط صفحه
            'promo_title'        => '🎉 تخفیف ویژه دانشجویی',
            'promo_text'         => 'با کد FANTASY20 از ۲۰٪ تخفیف بهره‌مند شوید.',
            'promo_code'         => 'FANTASY20',
            'promo_bg_from'      => '#edafb8',
            'promo_bg_to'        => '#ffc8dd',
            'promo_enabled'      => '1',

            // درباره ما
            'about_title'        => 'درباره ما',
            'about_text'         => 'ما یک فروشگاه فانتزی هستیم که با عشق، هدیه‌های شاد و لوازم‌التحریر رنگارنگ را برای شما انتخاب می‌کنیم.',
            'about_image'        => null,
            'about_feature_1'    => 'ارسال سریع و بسته‌بندی شاد',
            'about_feature_2'    => 'ضمانت بازگشت کالا',
            'about_feature_3'    => 'پشتیبانی ۷ روز هفته',

            // فوتر
            'footer_about'       => 'فروشگاه هدیه‌های فانتزی و لوازم‌التحریر شاد.',
            'footer_phone'       => '021-00000000',
            'footer_email'       => 'info@example.com',
            'footer_address'     => 'تهران، خیابان ...',
            'footer_instagram'   => 'https://instagram.com/',
            'footer_telegram'    => 'https://t.me/',
            'footer_whatsapp'    => 'https://wa.me/',
            'footer_copyright'   => '© ' . date('Y') . ' فانتزی‌فروشی — تمام حقوق محفوظ است.',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
