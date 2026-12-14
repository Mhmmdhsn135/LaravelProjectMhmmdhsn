<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index()
    {
        $wallet = auth()->user()->wallet()->firstOrCreate(
            ['user_id' => auth()->id()],
            ['balance' => 0]
        );
        $transactions = $wallet->transactions()->latest()->paginate(15);

        return view('wallet.index', compact('wallet', 'transactions'));
    }

    public function charge(Request $request)
    {
        $request->validate(['amount' => 'required|integer|min:1000']);

        // شبیه‌سازی درگاه پرداخت: مستقیم شارژ می‌کنیم
        // در مرحله بعدی به درگاه واقعی وصل می‌شود
        $wallet = auth()->user()->wallet()->firstOrCreate(
            ['user_id' => auth()->id()],
            ['balance' => 0]
        );

        DB::transaction(function () use ($wallet, $request) {
            $wallet->increment('balance', $request->amount);
            $wallet->transactions()->create([
                'amount'      => $request->amount,
                'type'        => 'deposit',
                'description' => 'شارژ کیف پول (درگاه شبیه‌سازی‌شده)',
            ]);
        });

        return back()->with('success', 'کیف پول با موفقیت شارژ شد. ✅');
    }
}
