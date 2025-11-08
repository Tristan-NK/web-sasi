<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RemaboxContent;

class RemaboxController extends Controller
{
    public function index()
    {
        $remaboxes = RemaboxContent::latest()->paginate(10);
        return view('admin.remabox.index', compact('remaboxes'));
    }

    public function create()
    {
        return view('admin.remabox.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'video' => 'nullable|file|mimes:mp4,mov,avi,webm|max:51200',
            'link' => 'nullable|url'
        ]);

        // Enregistrement de l'image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('remabox/images', 'public');
            $validated['image'] = $path;
        }

        // Enregistrement de la vidéo
        if ($request->hasFile('video')) {
            $path = $request->file('video')->store('remabox/videos', 'public');
            $validated['video'] = $path;
        }

        // Création de l'entrée
        RemaboxContent::create([
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? null,
            'video' => $validated['video'] ?? null,
            'link' => $validated['link'] ?? null,
        ]);

        return redirect()->route('admin.remabox.index')
            ->with('success', 'Remabox ajoutée avec succès.');
    }

    public function edit(RemaboxContent $remabox)
    {
        return view('admin.remabox.edit', compact('remabox'));
    }

    public function update(Request $request, RemaboxContent $remabox)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'video' => 'nullable|file|mimes:mp4,mov,avi,webm|max:51200',
            'link' => 'nullable|url'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('remabox/images', 'public');
        }

        if ($request->hasFile('video')) {
            $validated['video'] = $request->file('video')->store('remabox/videos', 'public');
        }

        $remabox->update([
            'title' => $validated['title'] ?? $remabox->title,
            'description' => $validated['description'] ?? $remabox->description,
            'image' => $validated['image'] ?? $remabox->image,
            'video' => $validated['video'] ?? $remabox->video,
            'link' => $validated['link'] ?? $remabox->link,
        ]);

        return redirect()->route('admin.remabox.index')
            ->with('success', 'Remabox mise à jour avec succès.');
    }

    public function destroy(RemaboxContent $remabox)
    {
        $remabox->delete();
        return redirect()->route('admin.remabox.index')
            ->with('success', 'Remabox supprimée avec succès.');
    }

    // Vue publique
    public function showPublic()
    {
        $remaboxes = RemaboxContent::latest()->get();
        return view('remabox', compact('remaboxes'));
    }
}
