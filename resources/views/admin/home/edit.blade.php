@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white">🏠 Modifier la page d'accueil</h1>
            <a href="{{ route('admin.home.index') }}"
               class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center border border-slate-600">
               <i class="fas fa-arrow-left mr-2"></i> Retour
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-900 border border-green-600 text-green-300 rounded-xl text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.home.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            @php
                $sectionsList = ['slider', 'presentation', 'remabox', 'services', 'footer'];
                $sectionIcons = [
                    'slider' => 'fas fa-images',
                    'presentation' => 'fas fa-user-tie',
                    'remabox' => 'fas fa-box',
                    'services' => 'fas fa-concierge-bell',
                    'footer' => 'fas fa-info-circle'
                ];
                $sectionTitles = [
                    'slider' => 'Slider d\'accueil',
                    'presentation' => 'Présentation',
                    'remabox' => 'Remabox',
                    'services' => 'Services',
                    'footer' => 'Pied de page'
                ];
            @endphp

            @foreach($sectionsList as $section)
                <div class="bg-slate-800 rounded-2xl shadow-xl p-8 border border-slate-700">
                    <h2 class="text-2xl font-bold mb-6 text-white flex items-center">
                        <i class="{{ $sectionIcons[$section] }} mr-3 text-blue-400"></i>
                        {{ $sectionTitles[$section] }}
                    </h2>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Colonne gauche -->
                        <div class="space-y-6">
                            <!-- Titre -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                                    <i class="fas fa-heading mr-2 text-blue-400"></i> Titre
                                </label>
                                <input type="text" name="{{ $section }}[title]"
                                    value="{{ old($section.'.title', $homeSections[$section]->title ?? '') }}"
                                    class="w-full px-4 py-3 bg-slate-700 border border-slate-600 text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 placeholder-slate-400"
                                    placeholder="Entrez le titre de cette section" required>
                                @error($section.'.title')
                                    <p class="text-red-400 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Contenu -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                                    <i class="fas fa-align-left mr-2 text-blue-400"></i> Contenu
                                </label>
                                <textarea name="{{ $section }}[content]" rows="6"
                                    class="w-full px-4 py-3 bg-slate-700 border border-slate-600 text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 placeholder-slate-400"
                                    placeholder="Saisissez le contenu de cette section">{{ old($section.'.content', $homeSections[$section]->content ?? '') }}</textarea>
                                @error($section.'.content')
                                    <p class="text-red-400 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Lien -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                                    <i class="fas fa-link mr-2 text-blue-400"></i> Lien (optionnel)
                                </label>
                                <input type="text" name="{{ $section }}[link]"
                                    value="{{ old($section.'.link', $homeSections[$section]->link ?? '') }}"
                                    class="w-full px-4 py-3 bg-slate-700 border border-slate-600 text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 placeholder-slate-400"
                                    placeholder="https://exemple.com">
                                @error($section.'.link')
                                    <p class="text-red-400 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Colonne droite -->
                        <div class="space-y-6">
                            <!-- Image -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                                    <i class="fas fa-image mr-2 text-blue-400"></i> Image (JPG, PNG, max 2MB)
                                </label>

                                <!-- Image actuelle -->
                                @if(isset($homeSections[$section]) && $homeSections[$section]->image)
                                    <div class="mb-4 p-4 bg-slate-700 rounded-xl border border-slate-600">
                                        <p class="text-sm font-medium text-slate-300 mb-2">Image actuelle :</p>
                                        <img src="{{ asset('storage/'.$homeSections[$section]->image) }}" alt="Image actuelle" class="w-full h-32 object-cover rounded-lg shadow">
                                    </div>
                                @endif

                                <!-- Nouvelle image -->
                                <div class="border-2 border-dashed border-slate-600 rounded-xl p-6 text-center hover:border-blue-400 transition duration-200 bg-slate-700">
                                    <input type="file" name="{{ $section }}[image]" accept="image/*"
                                        class="hidden" id="image-upload-{{ $section }}">
                                    <label for="image-upload-{{ $section }}" class="cursor-pointer">
                                        <i class="fas fa-cloud-upload-alt text-4xl text-slate-400 mb-4"></i>
                                        <p class="text-slate-300">Cliquez pour changer l'image</p>
                                        <p class="text-sm text-slate-500 mt-2">ou glissez-déposez ici</p>
                                    </label>
                                </div>
                                @error($section.'.image')
                                    <p class="text-red-400 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Activer la section -->
                            <div class="bg-slate-700 rounded-xl p-6 border border-slate-600">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-eye text-blue-400"></i>
                                        <div>
                                            <h4 class="text-sm font-semibold text-slate-300">Activation</h4>
                                            <p class="text-sm text-slate-400">Afficher cette section sur le site</p>
                                        </div>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="{{ $section }}[active]" value="1" class="sr-only peer"
                                            {{ isset($homeSections[$section]) && $homeSections[$section]->active ? 'checked' : '' }}>
                                        <div class="w-11 h-6 bg-slate-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-500"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Boutons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-slate-600">
                <a href="{{ route('admin.home.index') }}"
                   class="px-6 py-3 bg-slate-600 text-white font-semibold rounded-xl shadow hover:bg-slate-500 transition duration-200 flex items-center border border-slate-500">
                   <i class="fas fa-times mr-2"></i> Annuler
                </a>
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl shadow hover:bg-blue-500 transition duration-200 flex items-center">
                    <i class="fas fa-save mr-2"></i> Enregistrer les modifications
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
