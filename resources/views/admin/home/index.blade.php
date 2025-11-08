@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">

        <!-- 🔹 En-tête -->
        <div class="flex flex-col md:flex-row justify-between md:items-center mb-8 gap-4 md:gap-0">
            <h1 class="text-2xl sm:text-3xl font-bold text-white text-center md:text-left">
                🏠 Gestion de la Page d'Accueil
            </h1>

            <!-- Boutons -->
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('admin.home.edit') }}"
                   class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center justify-center">
                   <i class="fas fa-edit mr-2"></i> {{ $home ? 'Modifier' : 'Créer' }} le contenu
                </a>

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center justify-center border border-indigo-500">
                   <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                </a>
            </div>
        </div>

        <!-- 🔹 Message de succès -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-900 border border-green-600 text-green-300 rounded-xl text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- 🔹 Contenu -->
        @if($home)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- 🧩 Aperçu du contenu -->
                <div class="bg-slate-800 rounded-2xl shadow-xl p-6 sm:p-8 border border-slate-700">
                    <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <i class="fas fa-eye mr-2 text-blue-400"></i> Aperçu du contenu
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Titre principal</label>
                            <div class="p-3 bg-slate-700 rounded-lg border border-slate-600">
                                <p class="text-lg font-semibold text-white break-words">{{ $home->title ?? '—' }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Sous-titre</label>
                            <div class="p-3 bg-slate-700 rounded-lg border border-slate-600">
                                <p class="text-slate-300 break-words">{{ $home->subtitle ?? '—' }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Contenu</label>
                            <div class="p-3 bg-slate-700 rounded-lg border border-slate-600">
                                <p class="text-slate-300 break-words">{{ $home->content ?? 'Aucun contenu.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🖼️ Image d'accueil -->
                <div class="bg-slate-800 rounded-2xl shadow-xl p-6 sm:p-8 border border-slate-700">
                    <h3 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <i class="fas fa-image mr-2 text-blue-400"></i> Image d'accueil
                    </h3>

                    <div class="border-2 border-dashed border-slate-600 rounded-xl p-6 text-center bg-slate-700">
                        @if($home->image)
                            <img src="{{ asset('storage/'.$home->image) }}" 
                                 alt="Image accueil" 
                                 class="max-w-full max-h-64 mx-auto rounded-lg shadow-lg mb-4 object-cover">
                            <p class="text-sm text-slate-300">Image actuelle</p>
                        @else
                            <i class="fas fa-image text-4xl text-slate-400 mb-4"></i>
                            <p class="text-sm text-slate-500">Aucune image définie</p>
                        @endif
                    </div>
                </div>

            </div>
        @else
            <!-- 🈳 Aucun contenu -->
            <div class="bg-slate-800 rounded-2xl shadow-xl p-12 text-center border border-slate-700">
                <i class="fas fa-home text-6xl text-slate-400 mb-6"></i>
                <h3 class="text-2xl font-semibold text-white mb-4">Aucun contenu d'accueil défini</h3>
                <p class="text-slate-300 mb-8">Créez le contenu de votre page d'accueil pour commencer.</p>
                <a href="{{ route('admin.home.edit') }}"
                   class="inline-flex items-center bg-blue-600 hover:bg-blue-500 text-white px-8 py-4 rounded-xl shadow-lg transition duration-300">
                   <i class="fas fa-plus mr-2"></i> Créer le contenu d'accueil
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
