<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'فانتزی‌فروشی') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;700;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
<div class="min-h-screen flex flex-col items-center justify-center p-6">
    <div class="mb-6 text-center">
        <a href="/" class="text-4xl font-black" style="color: var(--color-fantasy-3);">
            🎈 فانتزی‌فروشی 🎈
        </a>
    </div>

    {{ $slot }}
</div>
</body>
</html>
