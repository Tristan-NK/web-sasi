@extends('layout')

@section('title', 'Politique de confidentialité')

@section('content')

<!-- 🟦 Section Hero -->
<section id="confidentialite-hero" style="background-color: #4f46e5; color: white; padding: 8rem 1rem;">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 style="font-size: 2.75rem; font-weight: bold; margin-bottom: 1rem;">Politique de Confidentialité</h1>
        <p style="font-size: 1.1rem; max-width: 700px; margin: 0 auto;">
            Découvrez comment SASI collecte, utilise et protège vos données personnelles.
        </p>
    </div>
</section>

<!-- 🔒 Contenu principal -->
<section class="max-w-5xl mx-auto py-16 px-6 leading-relaxed text-gray-700">
    <h2 class="text-2xl font-semibold mb-4">1. Collecte des informations</h2>
    <p>
        Nous recueillons des informations lorsque vous visitez notre site, remplissez un formulaire ou nous contactez.
    </p>

    <h2 class="text-2xl font-semibold mt-8 mb-4">2. Utilisation des données</h2>
    <p>
        Les données collectées servent uniquement à améliorer nos services et à répondre à vos demandes.
    </p>

    <h2 class="text-2xl font-semibold mt-8 mb-4">3. Protection des informations</h2>
    <p>
        SASI s’engage à assurer la sécurité de vos données grâce à des mesures techniques et organisationnelles adaptées.
    </p>
     <h2>4. Vos droits</h2>
        <p>Vous pouvez à tout moment demander la suppression ou la modification de vos données en nous contactant.
            </p>
</section>

@endsection
