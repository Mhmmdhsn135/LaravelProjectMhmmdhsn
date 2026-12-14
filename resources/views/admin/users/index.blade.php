@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-black mb-6" style="color: #669bbc;">کاربران</h1>

    <form method="GET" class="mb-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="جستجوی نام، ایمیل یا موبایل..." class="input-fantasy max-w-sm">
    </form>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#a2d2ff]/40">
            <tr>
                <th class="p-3 text-right">نام</th>
                <th class="p-3 text-right">ایمیل</th>
                <th class="p-3 text-right">موبایل</th>
                <th class="p-3 text-right">سفارش</th>
                <th class="p-3 text-right">نقش</th>
                <th class="p-3 text-right">عملیات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($users as $u)
                <tr class="border-t hover:bg-[#ffc8dd]/20">
                    <td class="p-3 font-bold">{{ $u->name }}</td>
                    <td class="p-3">{{ $u->email }}</td>
                    <td class="p-3">{{ $u->mobile ?? '-' }}</td>
                    <td class="p-3">{{ $u->orders_count }}</td>
                    <td class="p-3">
                        @if($u->is_admin)
                            <span class="bg-[#669bbc] text-white px-2 py-1 rounded-full text-xs">ادمین</span>
                        @else
                            <span class="bg-gray-200 px-2 py-1 rounded-full text-xs">عادی</span>
                        @endif
                    </td>
                    <td class="p-3 flex gap-2 flex-wrap">
                        <a href="{{ route('admin.users.show', $u) }}" class="text-[#669bbc] font-bold">مشاهده</a>
                        <form method="POST" action="{{ route('admin.users.toggle-admin', $u) }}">
                            @csrf @method('PATCH')
                            <button class="text-xs text-purple-600 font-bold">تغییر نقش</button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.toggle-status', $u) }}">
                            @csrf @method('PATCH')
                            <button class="text-xs text-yellow-600 font-bold">{{ $u->status === 'active' ? 'مسدود' : 'فعال' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-8 text-center text-gray-400">کاربری یافت نشد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
@endsection
