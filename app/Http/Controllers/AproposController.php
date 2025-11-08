<?php
namespace App\Http\Controllers;

use App\Models\Apropos;
use Illuminate\Http\Request;

class AproposController extends Controller
{
    public function index()
    {
        $apropos = Apropos::first();
        return view('pages.apropos', compact('apropos'));
    }

    public function adminIndex()
    {
        $apropos = Apropos::first();
        return view('admin.apropos.edit', compact('apropos'));
    }

    public function update(Request $request)
    {
        $apropos = Apropos::first() ?? new Apropos();

        $apropos->titre = $request->titre;
        $apropos->histoire = $request->histoire;
        $apropos->vision = $request->vision;
        $apropos->mot_dg = $request->mot_dg;

        if ($request->hasFile('image_dg')) {
            $apropos->image_dg = $request->file('image_dg')->store('apropos', 'public');
        }

        $apropos->save();

        return back()->with('success', 'Page À propos mise à jour avec succès.');
    }
}
