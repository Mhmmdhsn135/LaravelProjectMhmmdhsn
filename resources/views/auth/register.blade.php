<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="card-fantasy">
            <h1 class="text-3xl font-bold text-center mb-2" style="color: var(--color-fantasy-3);">
                🎁 عضویت در فانتزی‌فروشی 🎁
            </h1>
            <p class="text-center text-gray-500 mb-8">برای خرید هدیه‌های خاص ثبت‌نام کنید</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block font-bold mb-1">نام کامل</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="input-fantasy" placeholder="نام شما">
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-bold mb-1">ایمیل</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="input-fantasy" placeholder="you@example.com">
                    @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-bold mb-1">رمز عبور</label>
                    <input type="password" name="password" required class="input-fantasy" placeholder="••••••••">
                    @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-bold mb-1">تکرار رمز عبور</label>
                    <input type="password" name="password_confirmation" required class="input-fantasy" placeholder="••••••••">
                </div>

                <button type="submit" class="btn-fantasy w-full">ثبت‌نام</button>

                <p class="text-center text-sm text-gray-600">
                    قبلاً ثبت‌نام کرده‌اید؟
                    <a href="{{ route('login') }}" class="link-fantasy">وارد شوید</a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>
