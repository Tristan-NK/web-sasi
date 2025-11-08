@extends('layout')

@section('title', 'Nos Formations')

@section('content')

<script src="//unpkg.com/alpinejs" defer></script>

<!-- ✅ Lightbox2 pour rendre les images dynamiques -->
<link href="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/css/lightbox.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/js/lightbox.min.js"></script>

<style>
/* ===================== FORMATIONS CARDS ===================== */
.formation-card {
    background-color: #fff;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.formation-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}

.formation-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    cursor: pointer;
    transition: opacity 0.3s ease;
}
.formation-card img:hover {
    opacity: 0.9;
}

.formation-card-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex: 1;
}

.formation-card h3 {
    color: #4f46e5;
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.formation-card p {
    color: #374151;
    font-size: 0.95rem;
    margin-bottom: 12px;
    line-height: 1.5;
    text-align: justify;
}

/* ✅ Bouton Lire plus / Lire moins */
.btn-read-more {
    background-color: #4f46e5;
    color: #fff;
    border: none;
    font-size: 0.7rem;
    padding: 3px 8px;
    border-radius: 6px;
    cursor: pointer;
    margin-left: 5px;
    transition: background-color 0.2s ease;
}
.btn-read-more:hover {
    background-color: #4338ca;
}

.formation-card-details p {
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 4px;
}

.formation-card-details strong {
    color: #111827;
}

.formation-card-button {
    margin-top: 16px;
}

.formation-card-button a {
    display: inline-block;
    background-color: #4f46e5;
    color: #fff;
    font-weight: 600;
    padding: 10px 18px;
    border-radius: 12px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.formation-card-button a:hover {
    background-color: #4338ca;
}

/* 🖥️ Image + texte côte à côte sur écrans moyens et grands */
@media (min-width: 768px) {
    .formation-card {
        flex-direction: row;
        align-items: stretch;
    }

    .formation-card img {
        width: 45%;
        height: auto;
        border-radius: 0;
    }

    .formation-card-content {
        width: 55%;
        padding: 24px;
    }
}

/* 🌐 Grille fluide */
.formation-cards-container {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    justify-content: center;
}

/* 📱 Ajustements responsive */
@media (max-width: 640px) {
    .formation-card h3 {
        font-size: 1.2rem;
    }
    .formation-card p {
        font-size: 0.9rem;
    }
}

/* ✅ Espacement du hero section */
#formations-hero {
    background-color: #4f46e5;
    color: white;
    padding-top: 180px;  /* 👈 espace plus grand sous le header */
    padding-bottom: 120px;
    text-align: center;
}

#formations-hero h1 {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 20px;
}

#formations-hero p {
    font-size: 1.25rem;
    max-width: 800px;
    margin: 0 auto;
}

/* 🎨 Lightbox harmonisation */
.lb-data .lb-caption {
    color: #fff;
    font-size: 14px;
    text-align: center;
}
.lb-nav a.lb-prev, .lb-nav a.lb-next {
    opacity: 0.8;
}
</style>

<!-- 🟦 Section Hero -->
<section id="formations-hero">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1>Nos Formations Professionnelles</h1>
        <p>Découvrez nos formations pratiques et adaptée <br>pour renforcer vos compétences <br> en archivistique, numérique et gestion documentaire.</p>

    </div>
</section>

<!-- 🟩 Liste des Formations -->
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-16 text-gray-800 dark:text-white">
            Catalogue des Formations
        </h2>

        @if ($formations->isEmpty())
            <p class="text-center text-gray-500 dark:text-gray-400">
                Aucune formation n’est disponible pour le moment.
            </p>
        @else
            <div class="formation-cards-container">
                @foreach ($formations as $formation)
                    <div class="formation-card">
                        @if ($formation->image)
                            <!-- ✅ Image dynamique avec Lightbox -->
                            <a href="{{ asset('storage/' . $formation->image) }}" 
                               data-lightbox="formations" 
                               data-title="{{ $formation->titre }}">
                                <img src="{{ asset('storage/' . $formation->image) }}" alt="{{ $formation->titre }}">
                            </a>
                        @else
                            <div class="flex items-center justify-center bg-gray-200 text-gray-500 w-full h-56">
                                Pas d’image
                            </div>
                        @endif

                        <div class="formation-card-content" x-data="{ open: false }">
                            <div>
                                <h3>{{ $formation->titre }}</h3>

                                <p>
                                    <template x-if="!open">
                                        <span>
                                            {{ Str::limit($formation->description, 120) }}
                                            <button @click="open = true" class="btn-read-more">Lire plus</button>
                                        </span>
                                    </template>
                                    <template x-if="open">
                                        <span>
                                            {!! nl2br(e($formation->description)) !!}
                                            <button @click="open = false" class="btn-read-more">Lire moins</button>
                                        </span>
                                    </template>
                                </p>

                                <div class="formation-card-details">
                                    <p><strong>📍 Lieu :</strong> {{ $formation->lieu }}</p>
                                    <p><strong>🗓️ Dates :</strong> {{ $formation->date_debut }} → {{ $formation->date_fin ?? 'Non définie' }}</p>
                                    <p><strong>⏱️ Durée :</strong> {{ $formation->duree ?? 'À préciser' }}</p>
                                </div>
                            </div>

                            <div class="formation-card-button">
                               <a href="{{ route('formation.inscription', $formation->id) }}">S’inscrire</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection
