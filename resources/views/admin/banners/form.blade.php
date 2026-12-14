@extends('layouts.admin')
@section('content')
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">{{ isset($banner) ? 'ویرایش بنر' : 'بنر جدید' }}</h1>

    <form method="POST"
          action="{{ isset($banner) ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-3xl shadow p-8 max-w-2xl space-y-4">
        @csrf
        @if(isset($banner)) @method('PUT') @endif

        <div>
            <label class="block font-bold mb-1">عنوان</label>
            <input type="text" name="title" value="{{ old('title', $banner->title ?? '') }}" class="input-fantasy">
        </div>
        <div>
            <label class="block font-bold mb-1">زیرعنوان</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle ?? '') }}" class="input-fantasy">
        </div>
        <div>
            <label class="block font-bold mb-1">عکس بنر</label>
            @if(isset($banner) && $banner->url)
                <img src="{{ $banner->url }}" class="w-40 h-24 object-cover rounded-2xl mb-2">
            @endif
            <input type="file" name="image" accept="image/*" class="input-fantasy" @if(!isset($banner)) required @endif>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-bold mb-1">لینک دکمه</label>
                <input type="text" name="link" value="{{ old('link', $banner->link ?? '') }}" class="input-fantasy">
            </div>
            <div>
                <label class="block font-bold mb-1">متن دکمه</label>
                <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text ?? '') }}" class="input-fantasy">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-bold mb-1">ترتیب</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 0) }}" class="input-fantasy">
            </div>
            <label class="flex items-center gap-2 mt-6">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active ?? true))>
                فعال
            </label>
        </div>

        <div class="flex gap-3 pt-4">
            <button class="btn-fantasy">ذخیره</button>
            <a href="{{ route('admin.banners.index') }}" class="px-6 py-3 rounded-full bg-gray-200 font-bold">انصراف</a>
        </div>
    </form>
@endsection
