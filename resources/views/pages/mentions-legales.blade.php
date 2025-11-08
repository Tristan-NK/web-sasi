@extends('layout')

@section('title', 'Mentions légales')

@section('content')

<!-- 🟦 Section Hero -->
<section id="mentions-hero" style="background-color: #4f46e5; color: white; padding: 8rem 1rem;">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 style="font-size: 2.75rem; font-weight: bold; margin-bottom: 1rem;">Mentions Légales</h1>
        <p style="font-size: 1.1rem; max-width: 700px; margin: 0 auto;">
            Retrouvez ici les informations légales concernant le site et l’entreprise SASI.
        </p>
    </div>
</section>

<!-- 🧾 Contenu principal -->
<section class="max-w-5xl mx-auto py-16 px-6 leading-relaxed text-gray-700">
    <h2 class="text-2xl font-semibold mb-4">1. Éditeur du site</h2>
    <p>
        Société SASI - Systèmes d’Archivage et de Solutions Informatiques<br>
        Siège social : Libreville, Gabon<br>
        Email : contact@sasi.com<br>
        Téléphone : +241 01 23 45 67
    </p>

    <h2 class="text-2xl font-semibold mt-8 mb-4">2. Hébergement</h2>
    <p>
        Hébergeur : [Nom de ton hébergeur]<br>
        Adresse : [Adresse de l’hébergeur]
    </p>

    <h2 class="text-2xl font-semibold mt-8 mb-4">3. Propriété intellectuelle</h2>
    <p>
        Le contenu de ce site est protégé par les lois en vigueur sur la propriété intellectuelle.
        Toute reproduction, même partielle, est interdite sans autorisation.
    </p>
</section>

@endsection
