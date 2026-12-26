<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category', 'images')->latest();

        if ($search = $request->input('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);
        $this->saveGalleryImages($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'محصول ایجاد شد.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('images');
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            if ($product->image && ! str_starts_with($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        $this->saveGalleryImages($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'محصول به‌روزرسانی شد.');
    }

    public function destroy(Product $product)
    {
        if ($product->image && ! str_starts_with($product->image, 'http')) {
            Storage::disk('public')->delete($product->image);
        }
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image);
        }
        $product->delete();
        return back()->with('success', 'محصول حذف شد.');
    }

    public function deleteImage(ProductImage $image)
    {
        if (! str_starts_with($image->image, 'http')) {
            Storage::disk('public')->delete($image->image);
        }
        $image->delete();
        return back()->with('success', 'عکس حذف شد.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|integer|min:0',
            'discount_price' => 'nullable|integer|min:0|lt:price',
            'stock'          => 'required|integer|min:0',
            'category_id'    => 'required|exists:categories,id',
            'image'          => 'nullable|image|max:2048',
            'gallery.*'      => 'nullable|image|max:2048',
        ], [
            'discount_price.lt' => 'قیمت با تخفیف باید کمتر از قیمت اصلی باشد.',
        ]);
    }

    private function saveGalleryImages(Request $request, Product $product): void
    {
        if ($request->hasFile('gallery')) {
            $sort = ($product->images()->max('sort_order') ?? 0) + 1;
            foreach ($request->file('gallery') as $file) {
                $path = $file->store('products', 'public');
                $product->images()->create([
                    'image'      => $path,
                    'sort_order' => $sort++,
                ]);
            }
        }
    }
}
