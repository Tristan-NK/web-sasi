<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    // Affiche les settings (dashboard admin)
    public function index()
    {
        $settings = Setting::first();
        if (!$settings) {
            $settings = Setting::create([
                'primary_color' => null,
                'secondary_color' => null,
                'font_family' => null,
                'logo' => null,
            ]);
        }
        return view('admin.settings.index', compact('settings'));
    }

    // Formulaire d’édition
    public function edit(Setting $setting)
    {
        return view('admin.settings.edit', compact('setting'));
    }

    // Met à jour les settings
    public function update(Request $request, Setting $setting)
    {
        $data = $request->validate([
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'font_family' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:4096',
        ]);

        // Upload du logo
        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        $setting->update($data);

        return redirect()->route('admin.settings.index')->with('success', 'Paramètres mis à jour.');
    }
}
