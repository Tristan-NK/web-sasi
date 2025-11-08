<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;
use App\Mail\ContactMail;
use App\Mail\ContactConfirmationMail;

class ContactController extends Controller
{
    /**
     * 🟦 Affiche le formulaire de contact (page publique)
     */
    public function showForm()
    {
        return view('contact'); // resources/views/contact.blade.php
    }

    /**
     * 🟩 Enregistre le message et envoie les mails
     */
    public function store(Request $request)
    {
        // ✅ Validation des champs du formulaire
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'sujet' => 'nullable|string|max:255',
            'message' => 'required|string|',
        ]);

        // 📝 (Optionnel) Enregistrement dans la base de données
        Contact::create([
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'sujet' => $validated['sujet'] ?? 'Sans sujet',
            'message' => $validated['message'],
        ]);

        // 📩 Envoi du mail à l’entreprise SACI
        Mail::to('tristannkoghe7@gmail.com')->send(new ContactConfirmationMail($validated));

        // 📬 Envoi du mail de confirmation à l’utilisateur
        Mail::to($validated['email'])->send(new ContactConfirmationMail($validated['nom']));

        // ✅ Redirection avec message de succès
        return redirect()->back()->with('success', '✅ Votre message a bien été envoyé. Merci de nous avoir contactés !');
    }
}
