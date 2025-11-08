<x-app-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-gray-100 dark:bg-gray-900 px-4">
        <!-- Carte de confirmation -->
        <div class="bg-white dark:bg-gray-800 shadow-2xl rounded-3xl p-10 max-w-lg text-center transform transition-all duration-700 ease-out scale-95 opacity-0 animate-fadeIn">
            
            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/sasi-logo.png') }}" alt="Logo SASI" class="w-32 h-auto">
            </div>

            <!-- Message du DG -->
            <h2 class="text-2xl font-bold text-indigo-600 mb-4">Merci pour votre message !</h2>
            <p class="text-gray-700 dark:text-gray-300 mb-4">
                Le Directeur Général de SASI vous remercie pour votre prise de contact. 
            </p>
            
            <!-- Confirmation -->
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                Votre message a bien été envoyé et nous reviendrons vers vous dans les plus brefs délais.
            </p>

            <!-- Bouton retour -->
            <a href="{{ url('/') }}" 
               class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl shadow-md hover:bg-indigo-700 transition duration-300">
                Retour à l'accueil
            </a>
        </div>

        <style>
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fadeIn {
                animation: fadeIn 0.5s ease-out forwards;
            }
        </style>
    </div>
</x-app-layout>
