@extends('admin.layouts.app')

@section('content')
<div x-data="{ darkMode: false }"
     :class="{ 'dark': darkMode }"
     class="flex min-h-screen bg-[#f0f2f8] text-gray-800 font-inter transition-all duration-300">

    <!-- ✅ Main content uniquement -->
    <main class="flex-1 flex flex-col overflow-y-auto">

        <!-- Header -->
        <header class="bg-white shadow py-4 px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sticky top-0 z-10">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Tableau de bord</h1>
                <p class="text-gray-500 text-sm">Vue d’ensemble de votre activité</p>
            </div>

            <div class="flex items-center gap-3">
                <!-- 🏠 Bouton vers la page d’accueil -->
                <a href="{{ url('/') }}" 
                   target="_blank"
                   class="flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-blue-500 
                          text-white font-semibold px-4 py-2 rounded-xl shadow-md hover:from-indigo-700 hover:to-blue-600 
                          hover:scale-105 transform transition-all duration-200 ease-in-out text-sm w-full mt-3 sm:mt-0">
                    <i class="fas fa-home text-white text-base"></i>
                    <span>Page d’accueil</span>
                </a>

                <span class="font-medium text-gray-700 text-sm sm:text-base">
                    Bonjour Monsieur, {{ auth()->user()->name }}
                </span>
                <img src="{{ asset('img/sasi-logo.png.png') }}" alt="Avatar"
                     class="w-9 h-9 rounded-full border-2 border-blue-500 shadow-sm">
            </div>
        </header>

        <!-- Dashboard content -->
        <section class="flex-1 bg-[#f0f2f8] p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-5">

                @php
                    $cards = [
                        ['route' => 'admin.formations.index', 'icon' => 'fa-chalkboard-teacher', 'title' => 'Formations', 'color' => 'bg-blue-500'],
                        ['route' => 'admin.prestations.index', 'icon' => 'fa-cogs', 'title' => 'Prestations', 'color' => 'bg-gray-700 text-white'],
                        ['route' => 'admin.contacts.index', 'icon' => 'fa-envelope', 'title' => 'Contacts', 'color' => 'bg-red-500'],
                        ['route' => 'admin.newsletters.index', 'icon' => 'fa-paper-plane', 'title' => 'Bulletins', 'color' => 'bg-pink-500'],
                        ['route' => 'admin.remabox.index', 'icon' => 'fa-box', 'title' => 'Remabox', 'color' => 'bg-cyan-500'],
                        ['route' => 'admin.apropos.edit', 'icon' => 'fa-info-circle', 'title' => 'À propos', 'color' => 'bg-purple-500 text-white'],
                        ['route' => 'admin.settings.index', 'icon' => 'fa-sliders-h', 'title' => 'Paramètres', 'color' => 'bg-yellow-400 text-gray-900'],
                        ['route' => 'admin.home.index', 'icon' => 'fa-home', 'title' => 'Accueil', 'color' => 'bg-orange-500 text-white'],
                        // 🔹 Nouvelle carte ajoutée ici :
                        ['route' => 'admin.actualites.index', 'icon' => 'fa-newspaper', 'title' => 'Actualités', 'color' => 'bg-green-600 text-white'],
                    ];
                @endphp

                @foreach ($cards as $card)
                    <a href="{{ route($card['route']) }}"
                       class="relative {{ $card['color'] }} rounded-xl shadow-lg flex items-center justify-start gap-4 p-5 hover:scale-105 transition-all duration-200"
                       style="min-height: 110px;">
                        <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center bg-black/10 text-white">
                            <i class="fas {{ $card['icon'] }} text-xl"></i>
                        </div>

                        <div class="flex-1">
                            <div class="text-lg font-semibold leading-tight">
                                {{ $card['title'] }}
                            </div>
                        </div>
                    </a>
                @endforeach

            </div>
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
