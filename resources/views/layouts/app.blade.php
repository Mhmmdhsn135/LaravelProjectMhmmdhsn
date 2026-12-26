<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'فانتزی‌فروشی') }}</title>

    <!-- فونت فارسی -->
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;700;900&display=swap" rel="stylesheet">

    <!-- اسکریپت Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
@include('layouts.navigation')

@isset($header)
    <header class="bg-white/60 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto py-6 px-4">
            {{ $header }}
        </div>
    </header>
@endisset

<main class="min-h-screen">
    {{ $slot }}
</main>

@include('layouts.footer')

{{-- اسکریپت جداکننده سه‌رقمی اعداد (با نادیده گرفتن عناصر no-format) --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const skipClasses = ['no-format', 'phone'];

        function shouldSkip(node) {
            let el = node.parentElement;
            while (el) {
                if (skipClasses.some(cls => el.classList.contains(cls))) {
                    return true;
                }
                if (['SCRIPT', 'STYLE', 'INPUT', 'TEXTAREA', 'CODE', 'PRE'].includes(el.tagName)) {
                    return true;
                }
                el = el.parentElement;
            }
            return false;
        }

        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
        const regex = /\b\d{4,}\b/g;

        let node;
        while ((node = walker.nextNode())) {
            if (shouldSkip(node)) continue;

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
