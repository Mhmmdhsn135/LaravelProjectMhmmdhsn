<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $query = Wallet::with('user')->latest();

        if ($search = $request->input('q')) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $wallets = $query->paginate(15)->withQueryString();
        $total = Wallet::sum('balance');

        return view('admin.wallets.index', compact('wallets', 'total'));
    }

    public function transactions(Wallet $wallet)
    {
        $transactions = $wallet->transactions()->latest()->paginate(20);
        return view('admin.wallets.transactions', compact('wallet', 'transactions'));
    }

    public function adjust(Request $request, Wallet $wallet)
    {
        $request->validate([
            'amount'      => 'required|integer|min:1',
            'type'        => 'required|in:deposit,withdraw',
            'description' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($request, $wallet) {
                if ($request->type === 'deposit') {
                    $wallet->increment('balance', $request->amount);
                } else {
                    if ($wallet->balance < $request->amount) {
                        throw new \Exception('موجودی کافی نیست.');
                    }
                    $wallet->decrement('balance', $request->amount);
                }

                $wallet->transactions()->create([
                    'amount'      => $request->amount,
                    'type'        => $request->type,
                    'description' => $request->description ?? 'تنظیم توسط ادمین',
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'کیف پول به‌روزرسانی شد.');
    }
}
