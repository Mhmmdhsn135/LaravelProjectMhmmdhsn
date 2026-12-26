@extends('layouts.admin')
@section('content')
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">
        {{ isset($product) ? 'ویرایش محصول' : 'محصول جدید' }}
    </h1>

    <form method="POST"
          action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data"
          class="bg-white rounded-3xl shadow p-8 max-w-3xl space-y-4">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <div>
            <label class="block font-bold mb-1">نام محصول</label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" class="input-fantasy" required>
            @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-bold mb-1">دسته‌بندی</label>
            <select name="category_id" class="input-fantasy" required>
                <option value="">-- انتخاب --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? '') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block font-bold mb-1">قیمت اصلی (تومان)</label>
                <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" class="input-fantasy" required>
                @error('price') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-bold mb-1">قیمت با تخفیف (اختیاری)</label>
                <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price ?? '') }}" class="input-fantasy" placeholder="خالی بگذارید اگر تخفیف ندارد">
                @error('discount_price') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-bold mb-1">موجودی</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="input-fantasy" required>
                @error('stock') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block font-bold mb-1">عکس اصلی محصول</label>
            @if(isset($product) && $product->image_url)
                <img src="{{ $product->image_url }}" class="w-32 h-32 rounded-2xl object-cover mb-2">
            @endif
            <input type="file" name="image" accept="image/*" class="input-fantasy">
            @error('image') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-bold mb-1">گالری عکس‌ها (چند عکس)</label>
            <input type="file" name="gallery[]" accept="image/*" multiple class="input-fantasy">
            <p class="text-xs text-gray-500 mt-1">با Ctrl چند عکس انتخاب کنید.</p>

            @if(isset($product) && $product->images->isNotEmpty())
                <div class="grid grid-cols-4 gap-2 mt-3">
                    @foreach($product->images as $img)
                        <div class="relative">
                            <img src="{{ $img->url }}" class="w-full h-24 object-cover rounded-xl">
                            <form method="POST" action="{{ route('admin.product-images.destroy', $img) }}" class="absolute top-1 right-1">
                                @csrf @method('DELETE')
                                <button class="bg-red-500 text-white text-xs rounded-full w-6 h-6">×</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <label class="block font-bold mb-1">توضیحات</label>
            <textarea name="description" rows="4" class="input-fantasy">{{ old('description', $product->description ?? '') }}</textarea>
            @error('description') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-3 pt-4">
            <button class="btn-fantasy">ذخیره</button>
            <a href="{{ route('admin.products.index') }}" class="px-6 py-3 rounded-full bg-gray-200 font-bold">انصراف</a>
        </div>
    </form>
@endsection
