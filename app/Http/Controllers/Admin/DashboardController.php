<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Wallet;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'        => User::count(),
            'products'     => Product::count(),
            'orders'       => Order::count(),
            'orders_paid'  => Order::where('status', 'paid')->count(),
            'revenue'      => Order::where('status', 'paid')->sum('total_amount'),
            'wallet_total' => Wallet::sum('balance'),
            'low_stock'    => Product::where('stock', '<', 5)->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $recentUsers  = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentUsers'));
    }
}
