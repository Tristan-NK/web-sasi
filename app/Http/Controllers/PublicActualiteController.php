<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actualite; // ✅ Assure-toi que ce modèle existe

class PublicActualiteController extends Controller
{
    /**
     * Affiche toutes les actualités publiées
     */
    public function index()
    {
        // Récupère uniquement les actualités publiées
        $actualites = Actualite::where('is_published', true)->get();

        // Retourne la vue avec la variable
        return view('actualites.index', compact('actualites'));
    }

    /**
     * Affiche une actualité spécifique
     */
    public function show($id)
    {
        $actualite = Actualite::findOrFail($id);

        return view('actualites.show', compact('actualite'));
    }
}
