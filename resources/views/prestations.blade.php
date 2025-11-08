@extends('layout')

@section('title', 'Prestations')

@section('content')

<script src="//unpkg.com/alpinejs" defer></script>

<!-- ✅ Lightbox2 pour rendre les images interactives -->
<link href="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/css/lightbox.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/js/lightbox.min.js"></script>

<style>
/* ===================== HERO SECTION ===================== */
#prestations-hero {
    background-color: #4f46e5;
    color: white;
    padding: 8rem 1rem;
    text-align: center;
}

#prestations-hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

#prestations-hero p {
    font-size: 1.25rem;
    max-width: 700px;
    margin: 0 auto;
}

/* ===================== PRESTATIONS ===================== */
.prestations-section {
    padding: 2rem 1rem;
}

.section {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.section.reverse {
    flex-direction: column;
}

.text h2 {
    font-size: 1.75rem;
    font-weight: 600;
    color: #4f46e5;
    margin-bottom: 1rem;
}

.text p, .text ul {
    font-size: 1rem;
    color: #374151;
    line-height: 1.6;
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
    margin-left: 6px;
    transition: background-color 0.2s ease;
}
.btn-read-more:hover {
    background-color: #4338ca;
}

/* Images */
.images {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.images a {
    display: inline-block;
    position: relative;
    width: 100%;
    border-radius: 0.5rem;
    overflow: hidden;
    transition: transform 0.3s ease;
}
.images a:hover {
    transform: scale(1.02);
}

.images img {
    width: 100%;
    max-height: 300px;
    object-fit: cover;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: opacity 0.3s ease;
}
.images img:hover {
    opacity: 0.9;
}

/* Desktop : texte + images côte à côte */
@media(min-width: 768px) {
    .section {
        flex-direction: row;
        align-items: center;
    }
    .section.reverse {
        flex-direction: row-reverse;
    }
    .text, .images {
        flex: 1;
    }
    .images img {
        width: 100%;
        height: auto;
        max-height: 300px;
    }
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
<section id="prestations-hero">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1>Nos Prestations</h1>
        <p>Découvrez nos prestations professionnelles adaptées à vos besoins en archivistique, gestion documentaire et transformation numérique.</p>
    </div>
</section>

<!-- 🟩 Liste des Prestations -->
<section class="prestations-section bg-gray-50 dark:bg-gray-900">
    @if ($prestations->isEmpty())
        <div class="text-center py-20">
            <h2 class="text-2xl font-semibold text-gray-600">Aucune prestation disponible pour le moment.</h2>
        </div>
    @else
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-16 text-gray-800 dark:text-white">
                Catalogue de Nos Prestations
            </h2>

            @foreach ($prestations as $index => $prestation)
                <div class="section {{ $loop->index % 2 !== 0 ? 'reverse' : '' }}">
                    <div class="text" x-data="{ open: false }">
                        <h2>{{ $prestation->titre }}</h2>

                        <p>
                            <template x-if="!open">
                                <span>
                                    {{ Str::limit($prestation->description, 150) }}
                                    <button @click="open = true" class="btn-read-more">Lire plus</button>
                                </span>
                            </template>

                            <template x-if="open">
                                <span>
                                    {!! nl2br(e($prestation->description)) !!}
                                    <button @click="open = false" class="btn-read-more">Lire moins</button>
                                </span>
                            </template>
                        </p>
                    </div>

                    <div class="images">
                        @if ($prestation->image)
                            <!-- ✅ Image dynamique avec Lightbox -->
                            <a href="{{ asset('storage/' . $prestation->image) }}" 
                               data-lightbox="prestations" 
                               data-title="{{ $prestation->titre }}">
                                <img src="{{ asset('storage/' . $prestation->image) }}" 
                                     alt="{{ $prestation->titre }}">
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

@endsection
