@extends('layout')

@section('title', 'Module FLOWBOX - REMABOX')

@section('content')
<section class="remabox-detail">
    <h1>Module <span>FLOWBOX</span></h1>
    <p>
        Le module FLOWBOX automatise les processus métiers grâce à un moteur de workflow collaboratif.
        Il améliore la circulation de l’information et optimise la performance opérationnelle.
    </p>

    <ul class="feature-list">
        <li>Automatisation des circuits de validation</li>
        <li>Suivi des tâches et des délais en temps réel</li>
        <li>Tableaux de bord et indicateurs de performance</li>
        <li>Connexion sécurisée avec les autres modules REMABOX</li>
    </ul>

    <div class="back-link">
        <a href="{{ url('/remaboox') }}" class="btn-outline">← Retour à REMABOX</a>
    </div>
</section>
@endsection
