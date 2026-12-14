<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();

        if ($search = $request->input('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($cat = $request->input('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $cat));
        }

        if ($min = $request->input('min_price')) {
            $query->where('price', '>=', $min);
        }

        if ($max = $request->input('max_price')) {
            $query->where('price', '<=', $max);
        }

        if ($request->input('in_stock') === '1') {
            $query->where('stock', '>', 0);
        }

        // مرتب‌سازی
        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'cheapest'  => $query->orderBy('price', 'asc'),
            'expensive' => $query->orderBy('price', 'desc'),
            default     => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}
