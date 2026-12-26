<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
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

        $itemsTotal = $items->sum(fn($i) => $i->product->final_price * $i->quantity);

        return view('checkout.index', compact('items', 'itemsTotal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'   => 'required|string|max:255',
            'customer_phone'  => 'required|string|max:20',
            'address'         => 'required|string|max:500',
            'postal_code'     => 'required|string|max:10',
            'plaque'          => 'required|string|max:20',
            'shipping_method' => 'required|in:express,tipax',
            'payment_method'  => 'required|in:wallet,online',
        ]);

        $items = Cart::current()->with('product')->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'سبد خرید خالی است.');
        }

        $itemsTotal = $items->sum(fn($i) => $i->product->final_price * $i->quantity);

        $shippingCost = 0;
        if ($request->shipping_method === 'express') {
            $shippingCost = (int) Setting::get('shipping_express_cost', 50000);
        } elseif ($request->shipping_method === 'tipax') {
            $shippingCost = (int) Setting::get('shipping_tipax_cost', 80000);
        }

        $total = $itemsTotal + $shippingCost;

        foreach ($items as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', "موجودی محصول «{$item->product->name}» کافی نیست.");
            }
        }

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
            DB::transaction(function () use ($request, $items, $total, $shippingCost) {
                $order = Order::create([
                    'user_id'         => auth()->id(),
                    'customer_name'   => $request->customer_name,
                    'customer_phone'  => $request->customer_phone,
                    'total_amount'    => $total,
                    'status'          => 'pending',
                    'address'         => $request->address,
                    'postal_code'     => $request->postal_code,
                    'plaque'          => $request->plaque,
                    'shipping_method' => $request->shipping_method,
                    'shipping_cost'   => $shippingCost,
                ]);

                foreach ($items as $item) {
                    $order->items()->create([
                        'product_id' => $item->product_id,
                        'quantity'   => $item->quantity,
                        'price'      => $item->product->final_price,
                    ]);
                    $item->product->decrement('stock', $item->quantity);
                }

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
                    $order->update(['status' => 'paid']);
                }

                auth()->user()->update([
                    'name'   => $request->customer_name,
                    'mobile' => $request->customer_phone,
                ]);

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
