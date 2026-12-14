<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->latest()->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'دسته ایجاد شد.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        // جلوگیری از اینکه یک دسته، مادر خودش شود
        if (isset($data['parent_id']) && $data['parent_id'] == $category->id) {
            return back()->with('error', 'یک دسته نمی‌تواند مادر خودش باشد.');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'دسته به‌روزرسانی شد.');
    }

    public function destroy(Category $category)
    {
        // زیرگروه‌های این دسته به حالت بدون مادر تبدیل می‌شوند
        $category->children()->update(['parent_id' => null]);
        $category->delete();

        return back()->with('success', 'دسته حذف شد.');
    }
}
