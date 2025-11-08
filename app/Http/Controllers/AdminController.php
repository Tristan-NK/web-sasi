<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formation;
use App\Models\Actualite;
use App\Models\Prestation;
use App\Models\Contact;

class AdminController extends Controller
{
    // ✅ Tableau de bord admin
    public function index()
    {
        // Exemple de récupération des données
        $formations = Formation::count();
        $actualites = Actualite::count();
        $prestations = Prestation::count();
        $contacts = Contact::count();

        return view('admin.dashboard', compact('formations', 'actualites', 'prestations', 'contacts'));
    }

    /**
     * Backwards-compatible alias for routes expecting dashboard()
     */
    public function dashboard()
    {
        return $this->index();
    }
}
