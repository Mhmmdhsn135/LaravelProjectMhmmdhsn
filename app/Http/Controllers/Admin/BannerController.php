<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('sort_order')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.form');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('banners', 'public');
        }
        Banner::create($data);
        return redirect()->route('admin.banners.index')->with('success', 'بنر ایجاد شد.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $this->validateData($request);
        if ($request->hasFile('image')) {
            if ($banner->image && ! str_starts_with($banner->image, 'http')) {
                Storage::disk('public')->delete($banner->image);
            }
            $data['image'] = $request->file('image')->store('banners', 'public');
        }
        $banner->update($data);
        return redirect()->route('admin.banners.index')->with('success', 'بنر به‌روزرسانی شد.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image && ! str_starts_with($banner->image, 'http')) {
            Storage::disk('public')->delete($banner->image);
        }
        $banner->delete();
        return back()->with('success', 'بنر حذف شد.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
                'title'       => 'nullable|string|max:255',
                'subtitle'    => 'nullable|string|max:255',
                'image'       => $request->isMethod('post') ? 'required|image|max:4096' : 'nullable|image|max:4096',
                'link'        => 'nullable|string|max:500',
                'button_text' => 'nullable|string|max:100',
                'sort_order'  => 'nullable|integer|min:0',
                'is_active'   => 'nullable|boolean',
            ]) + ['is_active' => $request->has('is_active') ? 1 : 0];
    }
}
