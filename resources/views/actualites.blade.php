@extends('layout')

@section('title', 'Actualités')

@section('content')
<script src="//unpkg.com/alpinejs" defer></script>

<!-- ✅ Lightbox2 pour images interactives -->
<link href="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/css/lightbox.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/js/lightbox.min.js"></script>

<style>
/* ========================= SECTION HERO ========================= */
#actualites-hero {
    background: linear-gradient(135deg, #1E3A8A, #3B82F6);
    color: white;
    padding: 150px 10% 100px;
    text-align: center;
    
}

#actualites-hero h1 {
    font-family: 'Anton', sans-serif;
    font-size: 3rem;
    margin-bottom: 20px;
}

#actualites-hero p {
    font-size: 1.2rem;
    max-width: 800px;
    margin: 0 auto;
}

/* ========================= SECTION FEATURED ========================= */
.featured-actualite {
    background: #f8fafc;
    padding: 80px 10%;
}

.featured-actualite .section {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 30px;
}

.featured-actualite .text {
    width: 100%;
    max-width: 800px;
}

.featured-actualite .text h2 {
    font-family: 'Anton', sans-serif;
    color: #1E3A8A;
    font-size: 2rem;
    margin-bottom: 15px;
    text-align: center;
}

.featured-actualite .text p {
    color: #555;
    line-height: 1.7;
    text-align: justify;
    position: relative;
}

/* ✅ Bouton Lire plus / Lire moins */
.btn-read-more {
    background: #1E3A8A;
    color: white;
    border: none;
    font-size: 0.7rem;
    padding: 3px 8px;
    border-radius: 5px;
    cursor: pointer;
    margin-left: 5px;
    transition: background 0.2s;
}
.btn-read-more:hover {
    background: #2d4cc8;
}

/* ✅ Image dynamique */
.featured-actualite .image a {
    display: inline-block;
    width: 100%;
    max-width: 600px;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s ease;
}
.featured-actualite .image a:hover {
    transform: scale(1.02);
}
.featured-actualite .image img {
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    object-fit: cover;
    cursor: pointer;
}

/* ========================= SECTION LISTE ========================= */
.actualites-list {
    background: white;
    padding: 80px 10%;
    text-align: center;
}

.actualites-list h3 {
    font-family: 'Anton', sans-serif;
    color: #1E3A8A;
    font-size: 2rem;
    margin-bottom: 40px;
}

.actualites-list .grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.actualites-list article {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.actualites-list article:hover {
    transform: scale(1.03);
}

.actualites-list article a {
    display: block;
    position: relative;
}

.actualites-list article img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    cursor: pointer;
}

/* ========================= NEWSLETTER ========================= */
.newsletter {
    background: linear-gradient(135deg, #1E3A8A, #3B82F6);
    color: white;
    padding: 100px 10%;
    text-align: center;
}

.newsletter h3 {
    font-family: 'Anton', sans-serif;
    font-size: 2.5rem;
    margin-bottom: 20px;
}

.newsletter p {
    font-size: 1.1rem;
    margin-bottom: 30px;
}

.newsletter input {
    width: 100%;
    max-width: 500px;
    padding: 10px 15px;
    border-radius: 8px;
    border: none;
    outline: none;
}

.newsletter button {
    background: white;
    color: #1E3A8A;
    font-weight: bold;
    padding: 10px 25px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}
.newsletter button:hover {
    background: #e2e8f0;
}

/* ========================= LIGHTBOX STYLE ========================= */
.lb-data .lb-caption {
    color: #fff;
    font-size: 14px;
    text-align: center;
}
.lb-nav a.lb-prev, .lb-nav a.lb-next {
    opacity: 0.8;
}

/* ========================= RESPONSIVE ========================= */
@media (max-width: 900px) {
    #actualites-hero h1 {
        font-size: 2.2rem;
    }
    .featured-actualite {
        padding: 60px 6%;
    }
    .actualites-list {
        padding: 60px 6%;
    }
    .newsletter {
        padding: 80px 6%;
    }
}
</style>

<!-- 🟦 Section Hero -->
<section id="actualites-hero">
    <div class="max-w-7xl mx-auto text-center">
        <h1>Actualités & Événements</h1>
        <p>Restez informé des dernières nouvelles, événements et articles experts de SASI.</p>
    </div>
</section>

<!-- 🟩 Actualité en vedette -->
<section class="featured-actualite">
    <div class="section" x-data="{ open: false }">
        @if($actualites->isNotEmpty())
            @php $featured = $actualites->first(); @endphp
            <div class="text">
                <h2>{{ $featured->titre }}</h2>
                <p>
                    <template x-if="!open">
                        <span>
                            {{ Str::limit($featured->contenu, 400) }}
                            <button @click="open = true" class="btn-read-more">Lire plus</button>
                        </span>
                    </template>
                    <template x-if="open">
                        <span>
                            {!! nl2br(e($featured->contenu)) !!}
                            <button @click="open = false" class="btn-read-more">Lire moins</button>
                        </span>
                    </template>
                </p>
            </div>

            @if($featured->image)
                <div class="image">
                    <!-- ✅ Image dynamique Lightbox -->
                    <a href="{{ asset('storage/' . $featured->image) }}" 
                       data-lightbox="actualites" 
                       data-title="{{ $featured->titre }}">
                        <img src="{{ asset('storage/' . $featured->image) }}" alt="{{ $featured->titre }}">
                    </a>
                </div>
            @endif
        @else
            <p class="text-center text-gray-500">Aucune actualité pour le moment.</p>
        @endif
    </div>
</section>

<!-- 🟨 Liste de toutes les actualités -->
<section class="actualites-list">
    <h3>Toutes les actualités</h3>
    <div class="grid">
        @foreach($actualites->slice(1) as $actu)
            <article x-data="{ open: false }">
                @if($actu->image)
                    <!-- ✅ Image cliquable et téléchargeable -->
                    <a href="{{ asset('storage/' . $actu->image) }}" 
                       data-lightbox="actualites" 
                       data-title="{{ $actu->titre }}">
                        <img src="{{ asset('storage/' . $actu->image) }}" alt="{{ $actu->titre }}">
                    </a>
                @endif
                <div class="content">
                    <h4>{{ $actu->titre }}</h4>
                    <p>
                        <template x-if="!open">
                            <span>
                                {{ Str::limit($actu->contenu, 120) }}
                                <button @click="open = true" class="btn-read-more">Lire plus</button>
                            </span>
                        </template>
                        <template x-if="open">
                            <span>
                                {!! nl2br(e($actu->contenu)) !!}
                                <button @click="open = false" class="btn-read-more">Lire moins</button>
                            </span>
                        </template>
                    </p>
                </div>
            </article>
        @endforeach
    </div>
</section>

<!-- 🟪 Newsletter -->
<section class="newsletter">
    <div>
        <h3>Recevez nos dernières actualités</h3>
        <p>Abonnez-vous à notre newsletter pour rester informé des prochains événements et articles.</p>
        <form action="{{ route('newsletter.store') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Votre email" required>
            <button type="submit">S'abonner</button>
        </form>
    </div>
</section>

@endsection
