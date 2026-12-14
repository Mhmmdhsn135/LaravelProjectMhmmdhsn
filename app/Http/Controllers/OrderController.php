<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $items = Cart::current()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'سبد خرید خالی است.');
        }

        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);

        return view('checkout.index', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'address'        => 'required|string|max:500',
            'payment_method' => 'required|in:wallet,online',
        ]);

        $items = Cart::current()->with('product')->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'سبد خرید خالی است.');
        }

        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);

        // بررسی موجودی
        foreach ($items as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', "موجودی محصول «{$item->product->name}» کافی نیست.");
            }
        }

        // پرداخت با کیف پول
        if ($request->payment_method === 'wallet') {
            $wallet = auth()->user()->wallet()->firstOrCreate(
                ['user_id' => auth()->id()],
                ['balance' => 0]
            );

            if ($wallet->balance < $total) {
                return back()->with('error', 'موجودی کیف پول کافی نیست. لطفاً شارژ کنید.');
            }
        }

        try {
            DB::transaction(function () use ($request, $items, $total) {
                $order = Order::create([
                    'user_id'      => auth()->id(),
                    'total_amount' => $total,
                    'status'       => 'pending',
                    'address'      => $request->address,
                ]);

                foreach ($items as $item) {
                    $order->items()->create([
                        'product_id' => $item->product_id,
                        'quantity'   => $item->quantity,
                        'price'      => $item->product->price,
                    ]);
                    $item->product->decrement('stock', $item->quantity);
                }

                // پرداخت
                if ($request->payment_method === 'wallet') {
                    $wallet = auth()->user()->wallet;
                    $wallet->decrement('balance', $total);
                    $wallet->transactions()->create([
                        'amount'      => $total,
                        'type'        => 'withdraw',
                        'description' => "پرداخت سفارش #{$order->id}",
                    ]);
                    $order->update(['status' => 'paid']);
                } else {
                    // درگاه شبیه‌سازی‌شده: مستقیم paid می‌کنیم
                    $order->update(['status' => 'paid']);
                }

                // پاک کردن سبد
                Cart::current()->delete();
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.success')->with('success', 'سفارش با موفقیت ثبت شد. 🎉');
    }

    public function success()
    {
        return view('checkout.success');
    }

    public function index()
    {
        $orders = auth()->user()->orders()->with('items.product')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }
}
