@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">
        {{ isset($category) ? 'ویرایش دسته' : 'دسته جدید' }}
    </h1>

    <form method="POST"
          action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          class="bg-white rounded-3xl shadow p-8 max-w-lg space-y-4">
        @csrf
        @if(isset($category)) @method('PUT') @endif

        <div>
            <label class="block font-bold mb-1">نام دسته</label>
            <input type="text" name="name"
                   value="{{ old('name', $category->name ?? '') }}"
                   class="input-fantasy" required>
            @error('name')
            <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-bold mb-1">دسته مادر (اختیاری)</label>
            <select name="parent_id" class="input-fantasy">
                <option value="">-- بدون مادر (دسته اصلی) --</option>
                @foreach($allCategories as $parent)
                    <option value="{{ $parent->id }}"
                        @selected(old('parent_id', $category->parent_id ?? '') == $parent->id)>
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
            @error('parent_id')
            <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
            <p class="text-xs text-gray-500 mt-1">
                اگر این دسته زیرگروه است، مادرش را انتخاب کنید.
            </p>
        </div>

        <div class="flex gap-3 pt-4">
            <button class="btn-fantasy">ذخیره</button>
            <a href="{{ route('admin.categories.index') }}"
               class="px-6 py-3 rounded-full bg-gray-200 font-bold">انصراف</a>
        </div>
    </form>
@endsection
