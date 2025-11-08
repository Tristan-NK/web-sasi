@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Modifier le contenu Remabox</h1>

    <form action="{{ route('admin.remabox.update', $remabox) }}" method="POST" enctype="multipart/form-data"
          class="bg-white shadow-md rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Titre</label>
            <input type="text" name="title" value="{{ old('title', $remabox->title) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea name="description" rows="4"
                      class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">{{ old('description', $remabox->description) }}</textarea>
        </div>

        @if($remabox->image)
            <div class="mb-3">
                <img src="{{ asset('storage/'.$remabox->image) }}" alt="Image"
                     class="w-32 h-32 object-cover rounded-lg mb-2">
            </div>
        @endif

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
            <input type="url" name="link" value="{{ old('link', $remabox->link) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300">
        </div>

        <button type="submit"
                class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
            💾 Mettre à jour
        </button>
    </form>
</div>
@endsection
