@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white">📰 Modifier l'Actualité</h1>
            <a href="{{ route('admin.actualites.index') }}"
               class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center border border-slate-600">
               <i class="fas fa-arrow-left mr-2"></i> Retour
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-900 border border-green-600 text-green-300 rounded-xl text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-slate-800 rounded-2xl shadow-xl p-8 border border-slate-700">
            <form action="{{ route('admin.actualites.update', $actualite) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                        <i class="fas fa-heading mr-2 text-blue-400"></i> Titre de l'actualité
                    </label>
                    <input type="text" name="titre" value="{{ old('titre', $actualite->titre) }}"
                        class="w-full px-4 py-3 bg-slate-700 border border-slate-600 text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 placeholder-slate-400"
                        placeholder="Entrez le titre de l'actualité" required>
                    @error('titre')
                        <p class="text-red-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Contenu -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                        <i class="fas fa-align-left mr-2 text-blue-400"></i> Contenu de l'actualité
                    </label>
                    <textarea name="contenu" rows="8"
                        class="w-full px-4 py-3 bg-slate-700 border border-slate-600 text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 placeholder-slate-400"
                        placeholder="Rédigez le contenu de votre actualité">{{ old('contenu', $actualite->contenu) }}</textarea>
                    @error('contenu')
                        <p class="text-red-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Date de publication -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                        <i class="fas fa-calendar mr-2 text-blue-400"></i> Date de publication
                    </label>
                    <input type="date" name="date_publication" value="{{ old('date_publication', optional($actualite->date_publication)->format('Y-m-d')) }}"
                        class="w-full px-4 py-3 bg-slate-700 border border-slate-600 text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
                    @error('date_publication')
                        <p class="text-red-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Image -->
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-3 flex items-center">
                        <i class="fas fa-image mr-2 text-blue-400"></i> Image de l'actualité (JPG, PNG, max 2MB)
                    </label>

                    <!-- Image actuelle -->
                    @if($actualite->image)
                        <div class="mb-4 p-4 bg-slate-700 rounded-xl border border-slate-600">
                            <p class="text-sm font-medium text-slate-300 mb-2">Image actuelle :</p>
                            <img src="{{ asset('storage/'.$actualite->image) }}" alt="Image actuelle" class="w-32 h-32 object-cover rounded-lg shadow">
                        </div>
                    @endif

                    <!-- Nouvelle image -->
                    <div class="border-2 border-dashed border-slate-600 rounded-xl p-6 text-center hover:border-blue-400 transition duration-200 bg-slate-700">
                        <input type="file" name="image" accept="image/*"
                            class="hidden" id="image-upload">
                        <label for="image-upload" class="cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-4xl text-slate-400 mb-4"></i>
                            <p class="text-slate-300">Cliquez pour changer l'image</p>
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
                                <h4 class="text-sm font-semibold text-slate-300">Publication</h4>
                                <p class="text-sm text-slate-400">Rendre cette actualité visible sur le site</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" class="sr-only peer" {{ old('is_published', $actualite->is_published) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-slate-600 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-500"></div>
                        </label>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-slate-600">
                    <a href="{{ route('admin.actualites.index') }}"
                       class="px-6 py-3 bg-slate-600 text-white font-semibold rounded-xl shadow hover:bg-slate-500 transition duration-200 flex items-center border border-slate-500">
                       <i class="fas fa-times mr-2"></i> Annuler
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl shadow hover:bg-blue-500 transition duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i> Mettre à jour
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
