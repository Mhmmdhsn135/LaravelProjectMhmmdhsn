<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="card-fantasy">
            <h1 class="text-3xl font-bold text-center mb-2" style="color: var(--color-fantasy-3);">
                ✨ خوش آمدید ✨
            </h1>
            <p class="text-center text-gray-500 mb-8">به دنیای فانتزی هدیه‌ها وارد شوید</p>

            @if (session('status'))
                <div class="mb-4 p-3 rounded-2xl bg-green-100 text-green-800 text-sm">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block font-bold mb-1">ایمیل</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="input-fantasy" placeholder="you@example.com">
                    @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-bold mb-1">رمز عبور</label>
                    <input type="password" name="password" required
                           class="input-fantasy" placeholder="••••••••">
                    @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" class="rounded">
                        <span class="text-sm">مرا به خاطر بسپار</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="link-fantasy text-sm">فراموشی رمز؟</a>
                    @endif
                </div>

                <button type="submit" class="btn-fantasy w-full">ورود</button>

                <p class="text-center text-sm text-gray-600">
                    حساب ندارید؟
                    <a href="{{ route('register') }}" class="link-fantasy">ثبت‌نام کنید</a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>
