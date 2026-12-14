<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="card-fantasy">
            <h1 class="text-2xl font-black text-center mb-2" style="color: #669bbc;">کد ورود را وارد کنید</h1>
            <p class="text-center text-sm text-gray-500 mb-6">کد ۶ رقمی به شماره {{ session('login_mobile') }} پیامک شد.</p>

            {{-- فقط برای تست در لوکال --}}
            @if(session('test_login_code'))
                <div class="mb-4 p-3 rounded-2xl bg-yellow-100 text-yellow-800 text-sm text-center">
                    کد تست: <strong>{{ session('test_login_code') }}</strong>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 rounded-2xl bg-red-100 text-red-800 text-sm">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('login.verify.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block font-bold mb-1">کد ۶ رقمی</label>
                    <input type="text" name="code" required maxlength="6"
                           class="input-fantasy text-center tracking-widest text-xl" placeholder="------">
                </div>
                <button type="submit" class="btn-fantasy w-full">ورود به سایت</button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-xs text-gray-500 hover:text-[#669bbc]">تغییر شماره موبایل؟</a>
            </div>
        </div>
    </div>
</x-guest-layout>
