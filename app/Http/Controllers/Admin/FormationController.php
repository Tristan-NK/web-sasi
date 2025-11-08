<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // <-- Ajouté

class FormationController extends Controller
{
    public function index()
    {
        $formations = Formation::latest()->get();
        return view('admin.formations.index', compact('formations'));
    }

    public function create()
    {
        return view('admin.formations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required',
            'lieu' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date',
            'duree' => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('formations', 'public');
        }

        Formation::create($data);

        return redirect()->route('admin.formations.index')
            ->with('success', 'Formation ajoutée avec succès.');
    }

    public function edit(Formation $formation)
    {
        return view('admin.formations.edit', compact('formation'));
    }

    public function update(Request $request, Formation $formation)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required',
            'lieu' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date',
            'duree' => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($formation->image) {
                Storage::disk('public')->delete($formation->image);
            }
            $data['image'] = $request->file('image')->store('formations', 'public');
        }

        $formation->update($data);

        return redirect()->route('admin.formations.index')
            ->with('success', 'Formation mise à jour avec succès.');
    }

    public function show(Formation $formation)
    {
        return view('admin.formations.show', compact('formation'));
    }

    public function destroy(Formation $formation)
    {
        if ($formation->image) {
            Storage::disk('public')->delete($formation->image);
        }

        $formation->delete();

        return redirect()->route('admin.formations.index')
            ->with('success', 'Formation supprimée avec succès.');
    }

    public function inscriptions()
    {
        // Récupère toutes les inscriptions avec utilisateur et formation
        $inscriptions = DB::table('formation_user')
            ->leftJoin('users', 'formation_user.user_id', '=', 'users.id')
            ->leftJoin('formations', 'formation_user.formation_id', '=', 'formations.id')
            ->select(
                'formation_user.*',
                'users.name as user_name',
                'users.email as user_email',
                'formations.titre as formation_titre'
            )
            ->orderBy('formation_user.created_at', 'desc')
            ->get();

        // Debug: Afficher les données récupérées
        // dd($inscriptions);

        return view('admin.formations.inscriptions', compact('inscriptions'));
    }
    public function toggle($id)
{
    $formation = \App\Models\Formation::findOrFail($id);
    $formation->is_published = !$formation->is_published; // Inverse le statut
    $formation->save();

    return redirect()->back()->with('success', 'Le statut de la formation a été mis à jour.');
}

}
