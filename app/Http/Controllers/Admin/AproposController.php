<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Apropos;

class AproposController extends Controller
{
    public function edit()
    {
        $apropos = Apropos::first(); // Récupère le contenu existant
        return view('admin.apropos.edit', compact('apropos'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'histoire' => 'required|string',
            'mission' => 'required|string',
            'vision' => 'required|string',
        ]);

        $apropos = Apropos::first();
        if (!$apropos) {
            $apropos = new Apropos();
        }

        $apropos->histoire = $request->histoire;
        $apropos->mission = $request->mission;
        $apropos->vision = $request->vision;
        $apropos->save();

        return redirect()->route('admin.apropos.edit')->with('success', 'Page À propos mise à jour avec succès.');
    }
}
