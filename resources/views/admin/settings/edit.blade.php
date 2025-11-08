@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg border border-gray-100 p-8">

        <div class="flex justify-between items-center mb-8 border-b pb-3">
            <div class="flex space-x-3">
                <!-- 🔹 Bouton Tableau de bord -->
                <a href="{{ route('admin.dashboard') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow flex items-center transition">
                   <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                </a>

                <!-- 🔹 Bouton Retour -->
                <a href="{{ route('admin.settings.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow flex items-center transition">
                   <i class="fas fa-arrow-left mr-2"></i> Retour aux paramètres
                </a>
            </div>

            <h1 class="text-3xl font-bold text-gray-800">⚙️ Modifier les paramètres</h1>
        </div>

        <form action="{{ route('admin.settings.update', $setting) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Logo -->
            <div>
                <label class="block font-semibold text-gray-700 mb-2">Logo</label>
                @if($setting->logo)
                    <img src="{{ asset('storage/'.$setting->logo) }}" alt="Logo" class="w-32 mb-3 rounded shadow">
                @endif
                <input type="file" name="logo" 
                    class="block w-full text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            </div>

            <!-- Couleur principale -->
            <div>
                <label class="block font-semibold text-gray-700 mb-2">Couleur principale</label>
                <div class="flex items-center space-x-4">
                    <input type="color" name="primary_color" value="{{ $setting->primary_color ?? '#000000' }}" 
                        class="w-12 h-12 rounded-lg shadow border border-gray-300 cursor-pointer">
                    <input type="text" value="{{ $setting->primary_color ?? '#000000' }}" disabled
                        class="w-full bg-gray-100 rounded-lg px-3 py-2 text-gray-700 text-sm border border-gray-200">
                </div>
            </div>

            <!-- Couleur secondaire -->
            <div>
                <label class="block font-semibold text-gray-700 mb-2">Couleur secondaire</label>
                <div class="flex items-center space-x-4">
                    <input type="color" name="secondary_color" value="{{ $setting->secondary_color ?? '#ffffff' }}" 
                        class="w-12 h-12 rounded-lg shadow border border-gray-300 cursor-pointer">
                    <input type="text" value="{{ $setting->secondary_color ?? '#ffffff' }}" disabled
                        class="w-full bg-gray-100 rounded-lg px-3 py-2 text-gray-700 text-sm border border-gray-200">
                </div>
            </div>

            <!-- Police -->
            <div>
                <label class="block font-semibold text-gray-700 mb-2">Police (font-family)</label>
                <input type="text" name="font_family" value="{{ $setting->font_family ?? '' }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            </div>

            <!-- Bouton -->
            <div class="pt-4 flex justify-end">
                <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-indigo-300">
                    💾 Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
