@extends('layouts.admin')
@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-black" style="color: #669bbc;">محصولات</h1>
        <a href="{{ route('admin.products.create') }}" class="btn-fantasy">+ محصول جدید</a>
    </div>

    <form method="GET" class="mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="جستجوی نام محصول..." class="input-fantasy max-w-sm">
    </form>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#a2d2ff]/40">
            <tr>
                <th class="p-3 text-right">تصویر</th>
                <th class="p-3 text-right">نام</th>
                <th class="p-3 text-right">دسته</th>
                <th class="p-3 text-right">قیمت</th>
                <th class="p-3 text-right">موجودی</th>
                <th class="p-3 text-right">عملیات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($products as $p)
                <tr class="border-t border-gray-100 hover:bg-[#ffc8dd]/20">
                    <td class="p-3">
                        @if($p->primary_image_url)
                            <img src="{{ $p->primary_image_url }}" class="w-12 h-12 rounded-xl object-cover">
                        @endif
                    </td>
                    <td class="p-3 font-bold">{{ $p->name }}</td>
                    <td class="p-3">{{ $p->category->name ?? '-' }}</td>
                    <td class="p-3">
                        @if($p->discount_price && $p->discount_price < $p->price)
                            <div class="flex flex-col">
                                <span class="font-black" style="color: #669bbc;">{{ number_format($p->final_price) }}</span>
                                <span class="text-xs text-gray-400 line-through">{{ number_format($p->price) }}</span>
                                <span class="text-[10px] font-bold text-white px-1.5 py-0.5 rounded w-fit mt-1" style="background: #edafb8;">
                                {{ $p->discount_percent }}% تخفیف
                            </span>
                            </div>
                        @else
                            {{ number_format($p->price) }}
                        @endif
                    </td>
                    <td class="p-3 {{ $p->stock < 5 ? 'text-red-500 font-bold' : '' }}">{{ $p->stock }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.products.edit', $p) }}" class="text-[#669bbc] font-bold">ویرایش</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('حذف؟')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 font-bold">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-8 text-center text-gray-400">محصولی نیست.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
@endsection
