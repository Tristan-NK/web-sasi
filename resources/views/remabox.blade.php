@extends('layout')

@section('title', 'Remabox')

@section('content')

<!-- 🟦 SECTION HERO (même style que Formations) -->
<section id="remabox-hero">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1>Solution REMABOX</h1>
        <p>Découvrez une solution complète pour la gestion, le traitement et la sécurisation de vos informations d’entreprise.</p>
    </div>
</section>

<!-- 🌐 SECTION PRINCIPALE -->
<section id="remabox-page" class="solution-section">
    <h1 class="page-title">Nos differents <span class="highlight">MODULES</span></h1>
    <p class="intro-text">
        Découvrez les modules REMABOX, une solution complète pour la gestion, le traitement et la sécurisation de vos informations d’entreprise.
    </p>

    @if($remaboxes->isEmpty())
        <div class="empty-message">
            <p>Aucun contenu disponible pour le moment.</p>
        </div>
    @else
        <div class="remabox-grid">
            @foreach ($remaboxes as $box)
                <div class="remabox-card">
                    {{-- ✅ Image --}}
                    @if($box->image)
                        <img src="{{ asset('storage/' . $box->image) }}" alt="{{ $box->title }}" class="remabox-image">
                    @endif

                    <div class="remabox-content" x-data="{ open: false }">
                        {{-- ✅ Titre --}}
                        <h2>{{ $box->title }}</h2>

                        {{-- ✅ Description + bouton Lire plus --}}
                        <p class="description-text">
                            <span x-show="!open">
                                {{ Str::limit($box->description, 200) }}
                                <button 
                                    @click="open = true" 
                                    class="btn-read-more">
                                    Lire plus
                                </button>
                            </span>
                            <span x-show="open" x-cloak>
                                {!! nl2br(e($box->description)) !!}
                                <button 
                                    @click="open = false" 
                                    class="btn-read-more">
                                    Lire moins
                                </button>
                            </span>
                        </p>

                        {{-- ✅ Vidéo --}}
                        @if($box->video)
                            <div class="video-container mt-3">
                                <video controls class="remabox-video">
                                    <source src="{{ asset('storage/' . $box->video) }}" type="video/mp4">
                                    Votre navigateur ne supporte pas la lecture vidéo.
                                </video>
                            </div>
                        @endif

                        {{-- ✅ Lien d’action --}}
                        <div class="remabox-actions mt-3">
                            @if($box->link)
                                <a href="{{ $box->link }}" class="btn btn-primary" target="_blank">Découvrir</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- Alpine.js pour le bouton "Lire plus" --}}
<script src="//unpkg.com/alpinejs" defer></script>

<style>
/* 🟦 STYLE DE LA SECTION HERO (identique à Formations) */
#remabox-hero {
    background-color: #4f46e5; /* Indigo */
    color: white;
    padding: 8rem 1rem;
    text-align: center;
}
#remabox-hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
}
#remabox-hero p {
    font-size: 1.125rem;
    max-width: 700px;
    margin: 0 auto;
}

/* ======== STYLES DE LA PAGE REMABOX ======== */
.solution-section {
    padding: 60px 8%;
    background: #f8f9fa;
    text-align: center;
}

.page-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 15px;
}

.highlight {
    color: #0078ff;
}

.intro-text {
    font-size: 1.1rem;
    max-width: 800px;
    margin: 0 auto 40px;
    color: #555;
}

.empty-message {
    background: #fff3cd;
    border: 1px solid #ffeeba;
    padding: 20px;
    border-radius: 10px;
    display: inline-block;
    margin-top: 30px;
    color: #856404;
}

.remabox-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 25px;
}

.remabox-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.remabox-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
}

.remabox-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.remabox-content {
    padding: 20px;
    text-align: left;
}

.remabox-content h2 {
    font-size: 1.3rem;
    color: #222;
    margin-bottom: 10px;
}

.remabox-content p {
    color: #555;
    font-size: 0.95rem;
    margin-bottom: 15px;
    position: relative;
}

/* ✅ Bouton "Lire plus / Lire moins" */
.btn-read-more {
    background: #0078ff;
    color: white;
    border: none;
    font-size: 0.7rem;
    padding: 3px 8px;
    border-radius: 5px;
    margin-left: 6px;
    cursor: pointer;
    transition: background 0.2s;
    vertical-align: middle;
}

.btn-read-more:hover {
    background: #005ecb;
}

.remabox-actions {
    display: flex;
    gap: 10px;
}

.btn {
    display: inline-block;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.2s ease-in-out;
}

.btn-primary {
    background: #0078ff;
    color: white;
}

.btn-primary:hover {
    background: #005ecb;
}

/* 🎥 Vidéo */
.video-container {
    width: 100%;
    max-width: 400px;
    margin: 0 auto;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.remabox-video {
    width: 100%;
    height: auto;
    max-height: 250px;
    object-fit: contain;
    border-radius: 12px;
}
</style>
@endsection
