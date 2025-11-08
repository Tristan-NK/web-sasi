@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl p-6 sm:p-8">
        <!-- 🔹 En-tête -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 border-b pb-4">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 text-center sm:text-left">
                Modifier la page <span class="text-blue-600">À propos</span>
            </h1>

            <!-- 🔙 Bouton Retour -->
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-4 py-2 rounded-lg shadow-sm transition duration-200 w-full sm:w-auto">
                <i class="fas fa-arrow-left text-gray-600"></i>
                Retour au tableau de bord
            </a>
        </div>

        <!-- 🔹 Formulaire -->
        <form action="{{ route('admin.apropos.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Titre -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Titre :</label>
                <input type="text" name="titre"
                    value="{{ old('titre', $apropos->titre ?? '') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">
            </div>

            <!-- Notre Histoire -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Notre Histoire :</label>
                <textarea name="histoire" rows="5"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">{{ old('histoire', $apropos->histoire ?? '') }}</textarea>
            </div>

            <!-- Notre Vision -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Notre Vision :</label>
                <textarea name="vision" rows="5"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">{{ old('vision', $apropos->vision ?? '') }}</textarea>
            </div>

            <!-- Mot du DG -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mot du Directeur Général :</label>
                <textarea name="mot_dg" rows="5"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200">{{ old('mot_dg', $apropos->mot_dg ?? '') }}</textarea>
            </div>

            <!-- Image du DG -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Image du Directeur Général :</label>
                <input type="file" name="image_dg"
                    class="block w-full text-sm text-gray-600 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-200">

                @if(!empty($apropos->image_dg))
                    <div class="mt-4 flex justify-center sm:justify-start">
                        <img src="{{ asset('storage/' . $apropos->image_dg) }}"
                             alt="Image du Directeur Général"
                             class="w-32 h-32 object-cover rounded-lg border border-gray-300 shadow-sm">
                    </div>
                @endif
            </div>

            <!-- 🔹 Bouton Enregistrer -->
            <div class="flex flex-col sm:flex-row sm:justify-end gap-3 mt-6">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition duration-200 ease-in-out w-full sm:w-auto flex justify-center items-center gap-2">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
