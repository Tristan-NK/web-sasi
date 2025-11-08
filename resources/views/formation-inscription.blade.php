@extends('layout')
<x-app-layout>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8 relative">

        <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-8 relative">

            {{-- ✅ Loader (masqué par défaut) --}}
            <div id="loader"
                class="hidden absolute inset-0 items-center justify-center bg-white/80 dark:bg-gray-900/80 rounded-2xl z-20">
                <div class="w-16 h-16 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
            </div>

            <h2 class="text-3xl font-bold text-indigo-600 text-center mb-8">S’inscrire à une formation</h2>

            {{-- ✅ Message de succès --}}
            @if (session('success'))
                <div id="successMessage"
                    class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg text-center animate-fade-in">
                    {{ session('success') }}
                </div>
            @endif

            <form id="inscriptionForm" method="POST" action="{{ route('formation.store') }}" class="space-y-4 relative">
                @csrf

                <!-- Nom complet -->
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom complet</label>
                    <input type="text" name="nom" id="nom" value="{{ old('nom') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        required>
                    @error('nom')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Liste dynamique des formations -->
                <div>
                    <label for="formation_id"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300">Choisissez une formation</label>
                    <select name="formation_id" id="formation_id"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        required>
                        <option value="">-- Sélectionnez --</option>
                        @foreach ($formations as $formation)
                            <option value="{{ $formation->id }}"
                                {{ old('formation_id') == $formation->id ? 'selected' : '' }}>
                                {{ $formation->titre }}
                            </option>
                        @endforeach
                    </select>
                    @error('formation_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Titre du projet -->
                <div>
                    <label for="titre" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Titre du projet / sujet</label>
                    <input type="text" name="titre" id="titre" value="{{ old('titre') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        required>
                    @error('titre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date de début et fin -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="date_debut"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date de début</label>
                        <input type="date" name="date_debut" id="date_debut" value="{{ old('date_debut') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            required>
                        @error('date_debut')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_fin"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Date de fin</label>
                        <input type="date" name="date_fin" id="date_fin" value="{{ old('date_fin') }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('date_fin')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Durée -->
                <div>
                    <label for="duree" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Durée</label>
                    <input type="text" name="duree" id="duree" value="{{ old('duree') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('duree')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bouton -->
                <div class="text-center mt-4">
                    <button id="submitBtn" type="submit"
                        class="w-full px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl shadow hover:bg-indigo-700 transition duration-200">
                        ✅ Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ✅ Animation JS du loader --}}
    <script>
        const form = document.getElementById('inscriptionForm');
        const loader = document.getElementById('loader');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', () => {
            loader.classList.remove('hidden');
            loader.classList.add('flex'); // affichage du loader
            submitBtn.disabled = true;
        });

        // Si un message de succès existe, on le fait disparaître après 5 secondes
        const successMessage = document.getElementById('successMessage');
        if (successMessage) {
            setTimeout(() => {
                successMessage.classList.add('opacity-0', 'transition', 'duration-700');
                setTimeout(() => successMessage.remove(), 700);
            }, 5000);
        }
    </script>

    {{-- Petite animation fade-in --}}
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</x-app-layout>
