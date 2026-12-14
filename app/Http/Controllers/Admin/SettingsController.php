<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function edit()
    {
        $settings = Setting::all_as_array();
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        // فیلدهای عکسی که باید آپلود شوند
        $imageFields = ['site_logo', 'hero_image', 'about_image'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $oldPath = Setting::get($field);
                if ($oldPath && ! str_starts_with($oldPath, 'http')) {
                    Storage::disk('public')->delete($oldPath);
                }
                $data[$field] = $request->file($field)->store('settings', 'public');
            } else {
                // اگر فایل جدید نیامده، مقدار قبلی حفظ شود
                unset($data[$field]);
            }
        }

        // چک‌باکس‌ها (وقتی تیک نخورده باشند اصلاً ارسال نمی‌شوند)
        $checkboxFields = ['promo_enabled'];
        foreach ($checkboxFields as $field) {
            $data[$field] = $request->has($field) ? '1' : '0';
        }

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'تنظیمات با موفقیت ذخیره شد.');
    }
}
