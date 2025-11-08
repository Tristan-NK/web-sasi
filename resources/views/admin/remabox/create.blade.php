@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-6">
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center space-x-4">
            <!-- 🔹 Bouton Tableau de bord -->
            <a href="{{ route('admin.dashboard') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2.5 rounded-xl shadow-md transition duration-300 flex items-center border border-gray-500">
               <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
            </a>

            <h1 class="text-2xl font-bold text-gray-800">➕ Ajouter un contenu Remabox</h1>
        </div>
    </div>

    <form action="{{ route('admin.remabox.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white shadow-md rounded-xl p-6 space-y-5">
        @csrf

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Titre</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
            @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea name="description" rows="4"
                      class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Image (JPG, PNG, max 2MB)</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            @error('image') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Vidéo (MP4, MOV, max 50MB)</label>
            <input type="file" name="video" accept="video/*"
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
            @error('video') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Lien externe</label>
            <input type="url" name="link" value="{{ old('link') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
        </div>

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
            ✅ Enregistrer
        </button>
    </form>
</div>
@endsection
