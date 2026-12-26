<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>پنل ادمین — فانتزی‌فروشی</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
<div class="flex min-h-screen">
    <aside class="w-64 bg-white/90 backdrop-blur shadow-xl p-6 hidden md:block">
        <a href="{{ route('admin.dashboard') }}" class="text-2xl font-black block mb-8" style="color: #669bbc;">
            پنل ادمین
        </a>
        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="block p-3 rounded-xl hover:bg-[#ffc8dd]/40 font-bold">داشبورد</a>
            <a href="{{ route('admin.products.index') }}" class="block p-3 rounded-xl hover:bg-[#ffc8dd]/40 font-bold">محصولات</a>
            <a href="{{ route('admin.categories.index') }}" class="block p-3 rounded-xl hover:bg-[#ffc8dd]/40 font-bold">دسته‌بندی‌ها</a>
            <a href="{{ route('admin.orders.index') }}" class="block p-3 rounded-xl hover:bg-[#ffc8dd]/40 font-bold">سفارشات</a>
            <a href="{{ route('admin.users.index') }}" class="block p-3 rounded-xl hover:bg-[#ffc8dd]/40 font-bold">کاربران</a>
            <a href="{{ route('admin.wallets.index') }}" class="block p-3 rounded-xl hover:bg-[#ffc8dd]/40 font-bold">کیف پول‌ها</a>
            <a href="{{ route('admin.banners.index') }}" class="block p-3 rounded-xl hover:bg-[#ffc8dd]/40 font-bold">بنرها</a>
            <a href="{{ route('admin.settings.edit') }}" class="block p-3 rounded-xl hover:bg-[#ffc8dd]/40 font-bold">تنظیمات سایت</a>
            <hr class="my-3">
            <a href="{{ route('home') }}" class="block p-3 rounded-xl hover:bg-[#a2d2ff]/40 font-bold">بازگشت به سایت</a>
        </nav>
    </aside>

    <main class="flex-1 p-6 md:p-10">
        @if(session('success'))
            <div class="mb-4 p-4 rounded-2xl bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 rounded-2xl bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>

{{-- اسکریپت جداکننده سه‌رقمی اعداد در پنل ادمین --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
        const regex = /\b\d{4,}\b/g;

        let node;
        while ((node = walker.nextNode())) {
            const parent = node.parentNode;
            if (!parent || ['SCRIPT', 'STYLE', 'INPUT', 'TEXTAREA', 'CODE', 'PRE'].includes(parent.tagName)) {
                continue;
            }

            if (regex.test(node.nodeValue)) {
                node.nodeValue = node.nodeValue.replace(regex, function (num) {
                    return parseInt(num, 10).toLocaleString('en-US');
                });
            }
        }
    });
</script>

</body>
</html>
