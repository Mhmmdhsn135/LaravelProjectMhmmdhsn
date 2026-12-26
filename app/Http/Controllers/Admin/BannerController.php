<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    // همه بنرها رو از دیتابیس میاره و بر اساس ستون sort_order (ترتیب) مرتبشون می‌کنه.
    public function index()
    {
        $banners = Banner::orderBy('sort_order')->get();
        //می‌ره صفحه admin/banners/index.blade.php رو نشون بده و لیست بنرها رو بهش پاس می‌ده.
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'link'        => 'nullable|string|max:2048',
            'button_text' => 'nullable|string|max:100',
            'image'       => 'required|image|max:4096',
            'is_active'   => 'nullable|boolean',
        ]);

        $path = $request->file('image')->store('banners', 'public');
        $data['url']       = Storage::disk('public')->url($path);
        $data['sort_order'] = (int) Banner::max('sort_order') + 1;
        $data['is_active']  = $request->boolean('is_active', true);

        Banner::create($data);

        return redirect()->route('admin.banners.index')
            ->with('success', 'بنر با موفقیت اضافه شد.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title'       => 'nullable|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'link'        => 'nullable|string|max:2048',
            'button_text' => 'nullable|string|max:100',
            'image'       => 'nullable|image|max:4096',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('banners', 'public');
            $data['url'] = Storage::disk('public')->url($path);
        }

        $data['is_active'] = $request->boolean('is_active');
        $banner->update($data);

        return redirect()->route('admin.banners.index')
            ->with('success', 'بنر به‌روزرسانی شد.');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return back()->with('success', 'بنر حذف شد.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:banners,id',
        ]);

        foreach ($request->ids as $index => $id) {
            Banner::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
