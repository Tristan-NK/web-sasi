<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeContent;
use Illuminate\Support\Facades\Storage;

class HomeContentController extends Controller
{
    public function index()
    {
        $home = HomeContent::first();
        return view('admin.home.index', compact('home'));
    }

    public function edit()
    {
        $home = HomeContent::first();
        return view('admin.home.edit', compact('home'));
    }

    public function update(Request $request)
    {
        $home = HomeContent::first();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'active' => 'nullable|boolean',
        ]);

        // Gestion de l'image
        if ($request->hasFile('image')) {
            if ($home && $home->image) {
                Storage::disk('public')->delete($home->image);
            }
            $validated['image'] = $request->file('image')->store('home', 'public');
        }

        $validated['active'] = $request->has('active') ? 1 : 0;

        if ($home) {
            $home->update($validated);
        } else {
            HomeContent::create($validated);
        }

        return redirect()->route('admin.home.index')->with('success', 'Contenu de la page d’accueil mis à jour !');
    }
}
