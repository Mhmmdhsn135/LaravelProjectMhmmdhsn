<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // نمایش فرم ورود با شماره موبایل
    public function showLoginForm()
    {
        if (Auth::check()) return redirect()->route('home');
        return view('auth.login-email'); // همان فایل ویو را استفاده می‌کنیم
    }

    // دریافت موبایل و تولید کد
    public function sendCode(Request $request)
    {
        // اعتبارسنجی شماره موبایل (فرمت ایرانی: 09xxxxxxxxx)
        $request->validate([
            'mobile' => 'required|regex:/^09\d{9}$/'
        ], [
            'mobile.regex' => 'شماره موبایل باید با ۰۹ شروع شده و ۱۱ رقم باشد.'
        ]);

        $mobile = $request->mobile;

        // تولید کد ۶ رقمی
        $code = rand(100000, 999999);

        // پیدا کردن یا ساختن کاربر
        $user = User::firstOrCreate(
            ['mobile' => $mobile],
            [
                'name' => 'کاربر مهمان',
                'email' => $mobile . '@temp.local', // ایمیل موقت برای رعایت ساختار دیتابیس
                'password' => Hash::make(Str::random(16)), // رمز تصادفی
                'status' => 'active',
            ]
        );

        // ذخیره موقت کد در ستون پسورد
        $user->update(['password' => Hash::make($code)]);

        // در پروژه واقعی پیامک ارسال می‌شود. برای تست در لوکال:
        session(['test_login_code' => $code, 'login_mobile' => $mobile]);

        return redirect()->route('login.verify')->with('success', 'کد ورود به شماره شما ارسال شد.');
    }

    // نمایش فرم وارد کردن کد
    public function showVerifyForm()
    {
        if (!session('login_mobile')) return redirect()->route('login');
        return view('auth.login-code');
    }

    // بررسی کد و ورود
    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $mobile = session('login_mobile');
        $user = User::where('mobile', $mobile)->first();

        // بررسی اینکه آیا کد وارد شده با پسورد ذخیره شده matches می‌کند
        if (!$user || !Hash::check($request->code, $user->password)) {
            return back()->with('error', 'کد وارد شده اشتباه است.');
        }

        // لاگین کردن
        Auth::login($user);

        // پاک کردن کد و تغییر پسورد به یک رشته تصادفی (تا کد دوباره استفاده نشود)
        $user->update(['password' => Hash::make(Str::random(16))]);
        session()->forget(['login_mobile', 'test_login_code']);

        return redirect()->intended(route('home'))->with('success', 'خوش آمدید!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
