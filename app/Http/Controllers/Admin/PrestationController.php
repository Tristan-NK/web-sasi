<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prestation;
use Illuminate\Support\Facades\Storage;

class PrestationController extends Controller
{
    // Liste toutes les prestations pour le tableau de bord
    public function index()
    {
        $prestations = Prestation::orderBy('created_at', 'desc')->get();
        return view('admin.prestations.index', compact('prestations'));
    }

    // Formulaire de création
    public function create()
    {
        return view('admin.prestations.create');
    }

    // Enregistrement d’une nouvelle prestation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('prestations', 'public');
        }

        Prestation::create($validated);

        return redirect()->route('admin.prestations.index')
            ->with('success', 'Prestation ajoutée avec succès !');
    }

    // Formulaire d’édition
    public function edit(Prestation $prestation)
    {
        return view('admin.prestations.edit', compact('prestation'));
    }

    // Mise à jour
    public function update(Request $request, Prestation $prestation)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($prestation->image) {
                Storage::disk('public')->delete($prestation->image);
            }
            $validated['image'] = $request->file('image')->store('prestations', 'public');
        }

        $prestation->update($validated);

        return redirect()->route('admin.prestations.index')
            ->with('success', 'Prestation mise à jour avec succès !');
    }

    // Suppression
    public function destroy(Prestation $prestation)
    {
        if ($prestation->image) {
            Storage::disk('public')->delete($prestation->image);
        }

        $prestation->delete();

        return redirect()->route('admin.prestations.index')
            ->with('success', 'Prestation supprimée avec succès.');
    }
}
