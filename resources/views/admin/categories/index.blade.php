@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-black" style="color: #669bbc;">دسته‌بندی‌ها</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn-fantasy">+ دسته جدید</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-xl bg-green-100 text-green-700 font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 rounded-xl bg-red-100 text-red-700 font-bold">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#a2d2ff]/40">
            <tr>
                <th class="p-3 text-right">نام</th>
                <th class="p-3 text-right">تعداد محصول</th>
                <th class="p-3 text-right">عملیات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($categories as $c)
                {{-- دسته اصلی --}}
                <tr class="border-t hover:bg-[#ffc8dd]/20">
                    <td class="p-3 font-bold">{{ $c->name }}</td>
                    <td class="p-3">{{ $c->products_count }}</td>
                    <td class="p-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.categories.edit', $c) }}" class="text-[#669bbc] font-bold">ویرایش</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('حذف؟')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 font-bold">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- زیرگروه‌ها (سطح ۲) --}}
                @foreach($c->children as $child)
                    <tr class="border-t bg-[#a2d2ff]/5 hover:bg-[#ffc8dd]/20">
                        <td class="p-3 pr-10 text-gray-700">↳ {{ $child->name }}</td>
                        <td class="p-3">{{ $child->products_count }}</td>
                        <td class="p-3">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.categories.edit', $child) }}" class="text-[#669bbc] font-bold">ویرایش</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $child) }}" onsubmit="return confirm('حذف؟')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 font-bold">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- زیرگروه‌ها (سطح ۳) --}}
                    @foreach($child->children as $grand)
                        <tr class="border-t bg-[#a2d2ff]/10 hover:bg-[#ffc8dd]/20">
                            <td class="p-3 pr-20 text-gray-600">↳↳ {{ $grand->name }}</td>
                            <td class="p-3">{{ $grand->products_count }}</td>
                            <td class="p-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.categories.edit', $grand) }}" class="text-[#669bbc] font-bold">ویرایش</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $grand) }}" onsubmit="return confirm('حذف؟')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-500 font-bold">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            @empty
                <tr>
                    <td colspan="3" class="p-6 text-center text-gray-500">هنوز دسته‌ای ساخته نشده.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
