<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Actualite;

class ActualiteController extends Controller
{
    // Méthode pour afficher toutes les actualités
    public function index()
    {
        // Récupère uniquement les actualités publiées, triées par récentes
        $actualites = Actualite::where('is_published', true)
            ->latest()
            ->get();

        return view('actualites', compact('actualites'));
    }
}
