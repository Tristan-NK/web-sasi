@extends('layout')

@section('title', 'Inscription à une formation')

@section('content')
<div class="container py-5">

    <h2 class="mb-4 text-center text-primary">
        Inscription à la formation : <strong>{{ $formation->titre }}</strong>
    </h2>

    <div class="card shadow p-4 mx-auto" style="max-width: 750px;">
        <!-- 🟦 Détails de la formation -->
        <div class="mb-4">
            <h5 class="text-secondary mb-3">📘 Détails de la formation :</h5>
            <ul class="list-group list-group-flush mb-3">
                <li class="list-group-item">
                    <strong>🎯 Thème :</strong> {{ $formation->titre }}
                </li>
                <li class="list-group-item">
                    <strong>📅 Date début :</strong> {{ $formation->date_debut }}
                </li>
                <li class="list-group-item">
                    <strong>📅 Date fin :</strong> {{ $formation->date_fin ?? 'Non définie' }}
                </li>
                <li class="list-group-item">
                    <strong>⏱️ Durée :</strong> {{ $formation->duree ?? 'À préciser' }}
                </li>
                <li class="list-group-item">
                    <strong>📍 Lieu :</strong> {{ $formation->lieu }}
                </li>
            </ul>

            <!-- 🟨 Description complète -->
            <div class="p-3 bg-light rounded">
                <h6 class="fw-bold mb-2 text-primary">📝 Description :</h6>
                <p class="text-muted mb-0" style="text-align: justify;">
                    {!! nl2br(e($formation->description)) !!}
                </p>
            </div>
        </div>

        <!-- 🟩 Formulaire d'inscription -->
        <form action="{{ route('formation.store') }}" method="POST" class="mt-4">
            @csrf
            <input type="hidden" name="formation_id" value="{{ $formation->id }}">

            <div class="mb-3">
                <label for="nom" class="form-label fw-bold">Nom complet</label>
                <input type="text" name="nom" id="nom" class="form-control" placeholder="Votre nom complet" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-bold">Adresse e-mail</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="exemple@email.com" required>
            </div>

            <div class="mb-3">
                <label for="numero" class="form-label fw-bold">Numéro de téléphone</label>
                <input type="text" name="numero" id="numero" class="form-control" placeholder="+241..." required>
            </div>

            <div class="mb-3">
                <label for="message" class="form-label fw-bold">Message (optionnel)</label>
                <textarea name="message" id="message" rows="4" class="form-control" placeholder="Votre message..."></textarea>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('formation.index') }}" class="btn btn-secondary">← Retour</a>
                <button type="submit" class="btn btn-primary">S’inscrire</button>
            </div>
        </form>
    </div>
</div>
@endsection
