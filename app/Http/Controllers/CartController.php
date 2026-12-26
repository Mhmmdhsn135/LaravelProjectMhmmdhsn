<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::current()->with('product.category')->get();
        $total = $items->sum(fn($i) => $i->product->final_price * $i->quantity);

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'integer|min:1|max:99']);

        if ($product->stock < 1) {
            return back()->with('error', 'این محصول ناموجود است.');
        }

        $qty = $request->input('quantity', 1);
        $cartItem = Cart::current()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $qty);
        } else {
            Cart::create([
                'user_id'    => auth()->id(),
                'session_id' => session()->getId(),
                'product_id' => $product->id,
                'quantity'   => $qty,
            ]);
        }

        return back()->with('success', 'محصول به سبد اضافه شد. 🛒');
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);
        $cart->update(['quantity' => $request->quantity]);
        return back()->with('success', 'تعداد به‌روزرسانی شد.');
    }

    public function remove(Cart $cart)
    {
        $cart->delete();
        return back()->with('success', 'محصول از سبد حذف شد.');
    }
}
