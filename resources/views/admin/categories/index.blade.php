@extends('layouts.admin')
@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-black" style="color: #669bbc;">دسته‌بندی‌ها</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn-fantasy">+ دسته جدید</a>
    </div>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#a2d2ff]/40">
            <tr><th class="p-3 text-right">نام</th><th class="p-3 text-right">تعداد محصول</th><th class="p-3 text-right">عملیات</th></tr>
            </thead>
            <tbody>
            @foreach($categories as $c)
                <tr class="border-t hover:bg-[#ffc8dd]/20">
                    <td class="p-3 font-bold">{{ $c->name }}</td>
                    <td class="p-3">{{ $c->products_count }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.categories.edit', $c) }}" class="text-[#669bbc] font-bold">ویرایش</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('حذف؟')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 font-bold">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $categories->links() }}</div>
@endsection
