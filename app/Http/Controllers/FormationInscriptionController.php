<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formation;
use App\Models\User;

class FormationInscriptionController extends Controller
{
    public function showForm()
    {
        $formations = Formation::where('is_published',1)->get();
        return view('formation', compact('formations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'formation_id' => 'required|exists:formations,id',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'duree' => 'nullable|string|max:100',
        ]);

        $formation = Formation::findOrFail($request->formation_id);

        $formation->users()->attach(auth()->id() ?? 0, [
            'nom' => $request->nom,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'duree' => $request->duree,
        ]);

        return redirect()->back()->with('success', 'Votre inscription a été enregistrée !');
    }
}
