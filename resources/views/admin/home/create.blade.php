@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">

        <!-- Titre + boutons -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white">🏠 Créer le contenu d'accueil</h1>
            
            <div class="flex space-x-3">
                <!-- 🔙 Bouton retour -->
                <a href="{{ route('admin.home.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center border border-slate-600">
                   <i class="fas fa-arrow-left mr-2"></i> Retour
                </a>

                <!-- 🧭 Bouton tableau de bord -->
                <a href="{{ route('admin.dashboard') }}"
                   class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center border border-blue-500">
                   <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-900 border border-red-600 text-red-300 rounded-xl">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-slate-800 rounded-2xl shadow-xl p-8 border border-slate-700">
            <form action="{{ route('admin.home.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <!-- Titre principal -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                        <i class="fas fa-heading mr-2 text-blue-400"></i> Titre principal
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="w-full px-4 py-3 bg-slate-700 border border-slate-600 text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 placeholder-slate-400"
                        placeholder="Entrez le titre principal de votre page d'accueil" required>
                    @error('title')
                        <p class="text-red-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Sous-titre / contenu -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                        <i class="fas fa-align-left mr-2 text-blue-400"></i> Sous-titre / contenu
                    </label>
                    <textarea name="content" rows="6"
                        class="w-full px-4 py-3 bg-slate-700 border border-slate-600 text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 placeholder-slate-400"
                        placeholder="Ajoutez un sous-titre ou du contenu descriptif">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Image de fond -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                        <i class="fas fa-image mr-2 text-blue-400"></i> Image de fond (JPG, PNG, max 2MB)
                    </label>
                    <div class="border-2 border-dashed border-slate-600 rounded-xl p-6 text-center hover:border-blue-400 transition duration-200 bg-slate-700">
                        <input type="file" name="image" accept="image/*"
                            class="hidden" id="image-upload">
                        <label for="image-upload" class="cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-4xl text-slate-400 mb-4"></i>
                            <p class="text-slate-300">Cliquez pour sélectionner une image</p>
                            <p class="text-sm text-slate-500 mt-2">ou glissez-déposez ici</p>
                        </label>
                    </div>
                    @error('image')
                        <p class="text-red-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Publication -->
                <div class="bg-slate-700 rounded-xl p-6 border border-slate-600">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-eye text-blue-400"></i>
                            <div>
                                <h4 class="text-sm font-semibold text-slate-300">Affichage sur le site</h4>
                                <p class="text-sm text-slate-400">Rendre cette section visible sur la page d'accueil</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="active" value="1" class="sr-only peer" {{ old('active', true) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-slate-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-500"></div>
                        </label>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-slate-600">
                    <a href="{{ route('admin.home.index') }}"
                       class="px-6 py-3 bg-slate-600 text-white font-semibold rounded-xl shadow hover:bg-slate-500 transition duration-200 flex items-center border border-slate-500">
                       <i class="fas fa-times mr-2"></i> Annuler
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl shadow hover:bg-blue-500 transition duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i> Enregistrer le contenu
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
