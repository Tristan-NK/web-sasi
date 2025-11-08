@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">

        <div class="flex justify-between items-center mb-8">
            <div class="flex space-x-3">
                <!-- 🔹 Bouton Tableau de bord -->
                <a href="{{ route('admin.dashboard') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-xl shadow flex items-center transition duration-300">
                   <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                </a>

                <!-- 🔹 Bouton Retour -->
                <a href="{{ route('admin.actualites.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-3 rounded-xl shadow flex items-center transition duration-300">
                   <i class="fas fa-arrow-left mr-2"></i> Retour
                </a>
            </div>

            <h1 class="text-3xl font-bold text-indigo-600">📰 Nouvelle Actualité</h1>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="{{ route('admin.actualites.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-heading mr-2 text-indigo-600"></i> Titre de l'actualité
                    </label>
                    <input type="text" name="titre" value="{{ old('titre') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                        placeholder="Entrez le titre de l'actualité" required>
                    @error('titre')
                        <p class="text-red-500 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Contenu -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-align-left mr-2 text-indigo-600"></i> Contenu de l'actualité
                    </label>
                    <textarea name="contenu" rows="8"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                        placeholder="Rédigez le contenu de votre actualité">{{ old('contenu') }}</textarea>
                    @error('contenu')
                        <p class="text-red-500 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Date de publication -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-calendar mr-2 text-indigo-600"></i> Date de publication
                    </label>
                    <input type="date" name="date_publication" value="{{ old('date_publication', date('Y-m-d')) }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                    @error('date_publication')
                        <p class="text-red-500 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Image -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-image mr-2 text-indigo-600"></i> Image de l'actualité (JPG, PNG, max 2MB)
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-indigo-400 transition duration-200">
                        <input type="file" name="image" accept="image/*"
                            class="hidden" id="image-upload">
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

                <!-- Publication -->
                <div class="bg-gray-50 rounded-xl p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-eye text-indigo-600"></i>
                            <div>
                                <h4 class="text-sm font-semibold text-gray-800">Publication</h4>
                                <p class="text-sm text-gray-600">Rendre cette actualité visible sur le site</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" class="sr-only peer" {{ old('is_published', true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        </label>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.actualites.index') }}"
                       class="px-6 py-3 bg-gray-500 text-white font-semibold rounded-xl shadow hover:bg-gray-600 transition duration-200 flex items-center">
                       <i class="fas fa-times mr-2"></i> Annuler
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl shadow hover:bg-indigo-700 transition duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i> Publier l'actualité
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
