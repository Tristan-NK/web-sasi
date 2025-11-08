<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\FormationInscriptionMail;
use App\Mail\ConfirmationInscriptionMail;

class FormationController extends Controller
{
    /**
     * 🟦 Liste des formations publiées
     */
    public function index()
    {
        $formations = Formation::where('is_published', true)
            ->orderByDesc('date_debut')
            ->get();

        return view('formation', compact('formations'));
    }

    /**
     * 🟩 Formulaire d’inscription à une formation précise
     */
    public function showForm($id)
    {
        $formation = Formation::findOrFail($id);
        return view('formation.inscription', compact('formation'));
    }

    /**
     * 🟨 Enregistrer une inscription à une formation + envoi d’un mail
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'numero' => 'required|string|max:30',
            'message' => 'nullable|string|max:1000',
            'formation_id' => 'required|exists:formations,id',
        ]);

        $formation = Formation::findOrFail($validated['formation_id']);
        $user = Auth::user();

        // ✅ Enregistrement dans la table pivot
        DB::table('formation_user')->insert([
            'user_id' => $user ? $user->id : null, // Null si non connecté
            'formation_id' => $formation->id,
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'numero' => $validated['numero'],
            'message' => $validated['message'] ?? '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ✅ Envoi d’un mail à l’entreprise SACI
        Mail::to('tristannkoghe7@gmail.com')->send(new FormationInscriptionMail($formation, [
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'numero' => $validated['numero'],
            'message' => $validated['message'] ?? '',
        ]));

        // ✅ Envoi d’un mail de confirmation à l’utilisateur
        Mail::to($validated['email'])->send(new ConfirmationInscriptionMail($formation, $validated['nom']));

        return redirect()->back()->with('success', 'Votre inscription a bien été envoyée !');
    }

    /**
     * 🟥 Liste des inscriptions dans le tableau de bord admin
     */
    public function adminInscriptions()
    {
        $inscriptions = DB::table('formation_user')
            ->join('formations', 'formation_user.formation_id', '=', 'formations.id')
            ->leftJoin('users', 'formation_user.user_id', '=', 'users.id')
            ->select(
                'formation_user.*',
                'formations.titre as formation_titre',
                'users.name as utilisateur'
            )
            ->orderByDesc('formation_user.created_at')
            ->get();

        return view('admin.formations.inscriptions', compact('inscriptions'));
    }
    public function togglePublication($id)
{
    $formation = \App\Models\Formation::findOrFail($id);
    $formation->is_published = !$formation->is_published;
    $formation->save();

    return redirect()->back()->with('success', 
        $formation->is_published 
            ? '✅ Formation publiée avec succès !' 
            : '🚫 Formation masquée du site.'
    );
}

}
