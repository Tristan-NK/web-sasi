@extends('layout')

@section('title', 'À propos')

@section('content')
<section id="apropos-hero">
    <div class="container text-center">
        <h1>{{ $apropos->titre ?? 'À propos de nous' }}</h1>
        <p>Découvrez notre histoire, notre vision et le mot du Directeur Général.</p>
    </div>
</section>

<section id="histoire">
    <div class="container">
        <h2>Notre Histoire</h2>
        <p>{!! nl2br(e($apropos->histoire)) !!}</p>
    </div>
</section>

<section id="vision">
    <div class="container">
        <h2>Notre Vision & Valeurs</h2>
        <p>{!! nl2br(e($apropos->vision)) !!}</p>
    </div>
</section>

<section id="mot-dg">
    <div class="container flex items-center gap-10">
        @if($apropos->image_dg)
            <img src="{{ asset('storage/' . $apropos->image_dg) }}" alt="Directeur Général" class="dg-image">
        @endif
        <div>
            <h2>Mot du Directeur Général</h2>
            <p>{!! nl2br(e($apropos->mot_dg)) !!}</p>
        </div>
    </div>
</section>

<style>
#apropos-hero {
    background: linear-gradient(135deg, #1E3A8A, #3B82F6);
    color: white;
    padding: 100px 10%;
    text-align: center;
}
#histoire, #vision, #mot-dg {
    padding: 80px 10%;
    background: white;
    color: #333;
}
#mot-dg {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 40px;
}
.dg-image {
    width: 250px;
    border-radius: 50%;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}
.container h2 {
    color: #1E3A8A;
    font-size: 2rem;
    margin-bottom: 15px;
}
.container p {
    line-height: 1.8;
    text-align: justify;
}
@media (max-width: 900px) {
    #mot-dg { flex-direction: column; }
}
</style>
@endsection
