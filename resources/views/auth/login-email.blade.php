<x-guest-layout>
    <div class="w-full max-w-md mx-auto">
        <div class="card-fantasy">
            <h1 class="text-2xl font-black text-center mb-2" style="color: #669bbc;">ورود / ثبت‌نام</h1>
            <p class="text-center text-sm text-gray-500 mb-6">شماره موبایل خود را وارد کنید تا کد ورود برایتان پیامک شود.</p>

            @if(session('success'))
                <div class="mb-4 p-3 rounded-2xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif
            @error('mobile')
            <div class="mb-4 p-3 rounded-2xl bg-red-100 text-red-800 text-sm">{{ $message }}</div>
            @enderror

            <form method="POST" action="{{ route('login.send-code') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block font-bold mb-1">شماره موبایل</label>
                    <input type="text" name="mobile" value="{{ old('mobile') }}" required autofocus
                           class="input-fantasy text-center tracking-widest" placeholder="09123456789" dir="ltr">
                </div>
                <button type="submit" class="btn-fantasy w-full">دریافت کد ورود</button>
            </form>
        </div>
    </div>
</x-guest-layout>
