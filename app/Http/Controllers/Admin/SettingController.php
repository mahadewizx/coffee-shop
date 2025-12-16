<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first() ?? new Setting();

        $request->validate([
            'shop_name' => 'required|string',
            'logo' => 'nullable|image|max:2048',
            'instagram' => 'nullable|url',
            'facebook' => 'nullable|url',
            'tiktok' => 'nullable|url',
            'google_maps' => 'nullable|url',
        ]);

        $setting->shop_name = $request->shop_name;
        $setting->address = $request->address;
        $setting->phone = $request->phone;
        $setting->instagram = $request->instagram;
        $setting->facebook = $request->facebook;
        $setting->tiktok = $request->tiktok;
        $setting->google_maps = $request->google_maps;

        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::delete($setting->logo);
            }
            $setting->logo = $request->file('logo')->store('logos');
        }

        $setting->save();

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}
