<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestation;

class PrestationController extends Controller
{
    // Affiche toutes les prestations pour le public
    public function index()
    {
        $prestations = Prestation::orderBy('created_at', 'desc')->get();

        return view('prestations', compact('prestations'));
    }
}
