@extends('layout')

@section('content')

@php
    $sections = $homeSections ?? [];
@endphp

<!-- ========================= SLIDER ========================= -->
@if(isset($sections['slider']) && $sections['slider']->active)
<section class="home" style="background-image: url('{{ asset('storage/'.$sections['slider']->image) }}'); background-size: cover; background-position: center;">
    <div class="overlay text-center py-20 text-white">
        <h2 class="text-4xl font-bold mb-4">{{ $sections['slider']->title }}</h2>
        <p class="mb-6">{{ $sections['slider']->content }}</p>
        @if($sections['slider']->link)
        <a href="{{ $sections['slider']->link }}" class="btn">En savoir plus</a>
        @endif
    </div>
</section>
@endif

<!-- ========================= PRESENTATION ========================= -->
@if(isset($sections['presentation']) && $sections['presentation']->active)
<section class="presentation py-12 px-6">
    <h1 class="text-3xl font-bold mb-4">{{ $sections['presentation']->title }}</h1>
    <p>{{ $sections['presentation']->content }}</p>
</section>
@endif

<!-- ========================= REMABOX ========================= -->
@if(isset($sections['remabox']) && $sections['remabox']->active)
<section class="remabox py-12 px-6 flex flex-col md:flex-row items-center gap-6">
    <div class="flex-1">
        <h2 class="text-2xl font-semibold mb-2">{{ $sections['remabox']->title }}</h2>
        <p>{{ $sections['remabox']->content }}</p>
        @if($sections['remabox']->link)
        <a href="{{ $sections['remabox']->link }}" class="cta-link">En savoir plus</a>
        @endif
    </div>
    @if($sections['remabox']->image)
    <div class="flex-1">
        <img src="{{ asset('storage/'.$sections['remabox']->image) }}" alt="Remabox">
    </div>
    @endif
</section>
@endif

<!-- ========================= SERVICES ========================= -->
@if(isset($sections['services']) && $sections['services']->active)
<section class="services py-12 px-6">
    <h1 class="text-3xl font-bold mb-4">{{ $sections['services']->title }}</h1>
    <p class="mb-6">{{ $sections['services']->content }}</p>
</section>
@endif

<!-- ========================= FOOTER ========================= -->
@if(isset($sections['footer']) && $sections['footer']->active)
<footer class="bg-gray-900 text-white py-12 px-6">
    <h3 class="text-xl mb-4">{{ $sections['footer']->title }}</h3>
    <p>{{ $sections['footer']->content }}</p>
</footer>
@endif

@endsection
