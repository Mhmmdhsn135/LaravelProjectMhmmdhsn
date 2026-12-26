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
        $request->validate([
            'shipping_express_cost' => 'nullable|integer|min:0',
            'shipping_tipax_cost'   => 'nullable|integer|min:0',
        ]);

        $data = $request->except(['_token', '_method']);

        $imageFields = ['site_logo', 'hero_image', 'about_image'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $oldPath = Setting::get($field);
                if ($oldPath && ! str_starts_with($oldPath, 'http')) {
                    Storage::disk('public')->delete($oldPath);
                }
                $data[$field] = $request->file($field)->store('settings', 'public');
            } else {
                unset($data[$field]);
            }
        }

        $data['promo_enabled'] = $request->has('promo_enabled') ? '1' : '0';

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'تنظیمات ذخیره شد.');
    }
}
