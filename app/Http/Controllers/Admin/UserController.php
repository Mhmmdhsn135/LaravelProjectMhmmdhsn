<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('orders')->latest();

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $orders = $user->orders()->latest()->take(10)->get();
        $wallet = $user->wallet;
        return view('admin.users.show', compact('user', 'orders', 'wallet'));
    }

    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'نمی‌توانید نقش خودتان را تغییر دهید.');
        }
        $user->update(['is_admin' => ! $user->is_admin]);
        return back()->with('success', 'نقش کاربر تغییر کرد.');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['status' => $user->status === 'active' ? 'blocked' : 'active']);
        return back()->with('success', 'وضعیت کاربر تغییر کرد.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate(['password' => 'required|min:8']);
        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'رمز عبور تغییر کرد.');
    }
}
