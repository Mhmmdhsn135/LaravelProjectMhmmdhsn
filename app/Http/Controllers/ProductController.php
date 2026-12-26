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

        // ✅ فیلتر دسته با پشتیبانی از زیرگروه‌ها
        if ($cat = $request->input('category')) {
            $category = Category::where('slug', $cat)->first();
            if ($category) {
                $categoryIds = $this->getAllDescendantIds($category);
                $query->whereIn('category_id', $categoryIds);
            } else {
                // اگه دسته پیدا نشد، نتیجه خالی باشه
                $query->whereRaw('1 = 0');
            }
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

        // ✅ فقط دسته‌های اصلی + زیرگروه‌ها (درختی)
        $categories = Category::whereNull('parent_id')
            ->with('children.children')  // تا ۳ سطح
            ->get();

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

    /**
     * گرفتن همه شناسه‌های زیرگروه‌ها (تا هر عمقی)
     */
    private function getAllDescendantIds(Category $category): array
    {
        $ids = [$category->id];

        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getAllDescendantIds($child));
        }

        return $ids;
    }
    //تخفیف
    public function discounts()
    {
        $products = Product::with('category', 'images')
            ->whereNotNull('discount_price')
            ->whereColumn('discount_price', '<', 'price')
            ->where('stock', '>', 0)
            ->latest()
            ->paginate(12);

        return view('products.discounts', compact('products'));
    }
}
