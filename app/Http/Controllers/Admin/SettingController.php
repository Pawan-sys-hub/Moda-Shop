<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::getSetting();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'banner_title'          => 'required|string|max:150',
            'banner_subtitle'       => 'nullable|string|max:255',
            'site_discount_percent' => 'required|numeric|min:0|max:100',
            'banner_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $setting = Setting::getSetting();

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')->store('banners', 'public');
        }

        $setting->update($data);
        return back()->with('success', 'Settings updated successfully!');
    }
}
