<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <!-- Logo et titre -->
            <div class="flex items-center space-x-3">
                <img src="{{ asset('img/sasi-logo.png.png') }}" 
                     alt="Logo SASI"
                     class="w-10 h-10 rounded-full shadow-md border border-gray-300">
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    🛰️ Tour de contrôle <span class="text-indigo-600">SASI.app</span>
                </h2>
            </div>
        </div>
    </x-slot>

    <!-- Contenu principal -->
    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-2xl">
                <div class="p-6 text-gray-900 dark:text-gray-100 text-lg text-center">
                    ✅ Vous êtes connecté à votre espace d’administration.<br>
                    <span class="text-indigo-600 font-semibold">Bienvenue dans le centre de commande SASI.app.</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
