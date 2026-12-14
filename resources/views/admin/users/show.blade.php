<?php
@extends('layouts.admin')
@section('content')
    <a href="{{ route('admin.users.index') }}" class="text-[#669bbc] font-bold mb-4 inline-block">← بازگشت</a>
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">{{ $user->name }}</h1>

    <div class="grid md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">ایمیل</p><p class="font-bold">{{ $user->email }}</p></div>
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">موبایل</p><p class="font-bold">{{ $user->mobile ?? '-' }}</p></div>
        <div class="bg-white rounded-3xl p-5 shadow"><p class="text-sm text-gray-500">موجودی کیف پول</p><p class="font-bold">{{ number_format($wallet->balance ?? 0) }} ت</p></div>
    </div>

    <div class="bg-white rounded-3xl shadow p-6 mb-6 max-w-md">
        <h3 class="font-bold mb-3">تغییر رمز عبور</h3>
        <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" class="flex gap-2">
            @csrf @method('PATCH')
            <input type="text" name="password" placeholder="رمز جدید" class="input-fantasy" required minlength="8">
            <button class="btn-fantasy text-sm">تغییر</button>
        </form>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <h3 class="font-bold mb-3">آخرین سفارشات</h3>
        @forelse($orders as $o)
            <div class="flex justify-between border-b py-2 text-sm">
                <span>#{{ $o->id }} — {{ $o->status }}</span>
                <span>{{ number_format($o->total_amount) }} ت</span>
            </div>
        @empty
            <p class="text-gray-400 text-sm">سفارشی نیست.</p>
        @endforelse
    </div>
@endsection
