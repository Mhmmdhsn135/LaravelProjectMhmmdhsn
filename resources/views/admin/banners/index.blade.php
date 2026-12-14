@extends('layouts.admin')
@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-black" style="color: #669bbc;">بنرها</h1>
        <a href="{{ route('admin.banners.create') }}" class="btn-fantasy">+ بنر جدید</a>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        @forelse($banners as $b)
            <div class="card-fantasy">
                <img src="{{ $b->url }}" class="w-full h-40 object-cover rounded-2xl mb-3">
                <h3 class="font-bold">{{ $b->title ?? 'بدون عنوان' }}</h3>
                <p class="text-sm text-gray-500">{{ $b->subtitle }}</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.banners.edit', $b) }}" class="text-[#669bbc] font-bold text-sm">ویرایش</a>
                    <form method="POST" action="{{ route('admin.banners.destroy', $b) }}" onsubmit="return confirm('حذف؟')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 font-bold text-sm">حذف</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="col-span-2 text-center text-gray-400 py-10">بنری نیست.</p>
        @endforelse
    </div>
@endsection
