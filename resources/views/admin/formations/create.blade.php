@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">

        {{-- 🔙 Bouton retour au tableau de bord --}}
        <div class="mb-6">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center bg-gray-700 hover:bg-gray-600 text-white px-5 py-2.5 rounded-xl shadow-md border border-gray-600 transition duration-300">
                <i class="fas fa-arrow-left mr-2 text-indigo-400"></i> Retour au tableau de bord
            </a>
        </div>

        <div class="flex justify-between items-center mb-8">
            <div class="flex items-center space-x-4">
                <h1 class="text-3xl font-bold text-indigo-600">🎓 Nouvelle Formation</h1>
            </div>
            {{-- 🔁 Bouton retour à la liste des formations --}}
            <a href="{{ route('admin.formations.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center">
               <i class="fas fa-list mr-2"></i> Liste des formations
            </a>
        </div>

        {{-- ✅ Message de succès --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- ⚠️ Message d'erreur --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 🧩 Formulaire de création --}}
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="{{ route('admin.formations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                {{-- 📝 Informations générales --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-indigo-600"></i> Informations générales
                    </h3>

                    {{-- Titre --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-heading mr-2 text-indigo-600"></i> Titre de la formation
                        </label>
                        <input type="text" name="titre" value="{{ old('titre') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                            placeholder="Entrez le titre de la formation" required>
                        @error('titre')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-align-left mr-2 text-indigo-600"></i> Description
                        </label>
                        <textarea name="description" rows="6"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                            placeholder="Décrivez le contenu de la formation">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Lieu --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-map-marker-alt mr-2 text-indigo-600"></i> Lieu
                        </label>
                        <input type="text" name="lieu" value="{{ old('lieu') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                            placeholder="Ville, adresse ou lieu de formation" required>
                        @error('lieu')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- 📅 Dates et durée --}}
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-calendar-alt mr-2 text-indigo-600"></i> Dates et durée
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Date de début --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-play-circle mr-2 text-green-600"></i> Date de début
                            </label>
                            <input type="date" name="date_debut" value="{{ old('date_debut') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required>
                            @error('date_debut')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Date de fin --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-stop-circle mr-2 text-red-600"></i> Date de fin (facultatif)
                            </label>
                            <input type="date" name="date_fin" value="{{ old('date_fin') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                            @error('date_fin')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    {{-- Durée --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-clock mr-2 text-indigo-600"></i> Durée (facultatif)
                        </label>
                        <input type="text" name="duree" value="{{ old('duree') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                            placeholder="Ex: 3 jours, 2 semaines, 40 heures">
                        @error('duree')
                            <p class="text-red-500 text-sm mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- 🖼️ Image --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-image mr-2 text-indigo-600"></i> Image de la formation (JPG, PNG, max 2MB)
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-indigo-400 transition duration-200">
                        <input type="file" name="image" accept="image/*" class="hidden" id="image-upload">
                        <label for="image-upload" class="cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600">Cliquez pour sélectionner une image</p>
                            <p class="text-sm text-gray-500 mt-2">ou glissez-déposez ici</p>
                        </label>
                    </div>
                    @error('image')
                        <p class="text-red-500 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- 👁️ Publication --}}
                <div class="bg-gray-50 rounded-xl p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-eye text-indigo-600"></i>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-800">Publication</h4>
                                <p class="text-sm text-gray-600">Rendre cette formation visible sur le site</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" class="sr-only peer" {{ old('is_published', true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-indigo-600 peer-focus:ring-4 peer-focus:ring-indigo-300 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full peer-checked:after:border-white"></div>
                        </label>
                    </div>
                </div>

                {{-- 🧭 Boutons de navigation --}}
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.formations.index') }}"
                       class="px-6 py-3 bg-gray-500 text-white font-semibold rounded-xl shadow hover:bg-gray-600 transition duration-200 flex items-center">
                       <i class="fas fa-times mr-2"></i> Annuler
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl shadow hover:bg-indigo-700 transition duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i> Créer la formation
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
