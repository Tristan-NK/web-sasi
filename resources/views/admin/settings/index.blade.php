@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between md:items-center mb-8 gap-4 md:gap-0">
            <div class="flex flex-col sm:flex-row items-start sm:items-center sm:space-x-4 gap-3 sm:gap-0">
                <a href="{{ route('admin.dashboard') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2.5 rounded-xl shadow-md transition duration-300 flex items-center border border-gray-500">
                   <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                </a>

                <h1 class="text-2xl sm:text-3xl font-bold text-indigo-600 mt-2 sm:mt-0">⚙️ Paramètres du Site</h1>
            </div>

            <a href="{{ route('admin.settings.edit', $settings) }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center justify-center text-center w-full sm:w-auto">
               <i class="fas fa-edit mr-2"></i> Modifier les paramètres
            </a>
        </div>

        <!-- Message de succès -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- Contenu principal -->
        <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- Logo -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-image mr-2 text-indigo-600"></i> Logo du site
                    </h3>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center">
                        @if($settings && $settings->logo)
                            <img src="{{ asset('storage/'.$settings->logo) }}" alt="Logo" class="max-w-32 max-h-32 mx-auto mb-4 rounded-lg shadow">
                            <p class="text-sm text-gray-600">Logo actuel défini</p>
                        @else
                            <i class="fas fa-image text-4xl text-gray-300 mb-4"></i>
                            <p class="text-sm text-gray-500">Aucun logo défini</p>
                        @endif
                    </div>
                </div>

                <!-- Couleurs -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-palette mr-2 text-indigo-600"></i> Thème et couleurs
                    </h3>
                    <div class="space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Couleur principale</span>
                            <div class="flex items-center space-x-3 mt-2 sm:mt-0">
                                <div class="w-6 h-6 rounded-full border-2 border-gray-300" style="background-color: {{ $settings->primary_color ?? '#000000' }}"></div>
                                <span class="text-sm text-gray-600">{{ $settings->primary_color ?? 'non définie' }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Couleur secondaire</span>
                            <div class="flex items-center space-x-3 mt-2 sm:mt-0">
                                <div class="w-6 h-6 rounded-full border-2 border-gray-300" style="background-color: {{ $settings->secondary_color ?? '#ffffff' }}"></div>
                                <span class="text-sm text-gray-600">{{ $settings->secondary_color ?? 'non définie' }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Police</span>
                            <span class="text-sm text-gray-600 mt-2 sm:mt-0">{{ $settings->font_family ?? 'non définie' }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
