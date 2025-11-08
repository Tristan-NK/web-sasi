@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-6">
    <!-- 🔹 En-tête -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div class="flex items-center flex-wrap gap-4">
            <!-- Bouton Tableau de bord -->
            <a href="{{ route('admin.dashboard') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2.5 rounded-xl shadow-md transition duration-300 flex items-center border border-gray-500">
               <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
            </a>

            <h1 class="text-2xl font-bold text-gray-800">📦 Gestion de Remabox</h1>
        </div>

        <!-- Bouton Ajouter un contenu -->
        <a href="{{ route('admin.remabox.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl shadow-md border border-blue-500 transition duration-300 text-center w-full sm:w-auto">
           ➕ Ajouter un contenu
        </a>
    </div>

    <!-- 🔹 Message de succès -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- 🔹 Grille de contenu -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($remaboxes as $remabox)
        <div class="bg-white rounded-xl shadow p-4 hover:shadow-lg transition flex flex-col justify-between">
            @if($remabox->image)
                <img src="{{ asset('storage/'.$remabox->image) }}" alt="Image"
                     class="w-full h-48 object-cover rounded-lg mb-3">
            @endif

            <div>
                <h2 class="text-lg font-semibold text-gray-800">{{ $remabox->title }}</h2>
                <p class="text-gray-600 mt-2">{{ Str::limit($remabox->description, 120) }}</p>

                @if($remabox->video_url)
                    <a href="{{ $remabox->video_url }}" target="_blank"
                       class="block mt-3 text-blue-600 hover:underline">🎥 Voir la vidéo</a>
                @endif

                @if($remabox->link)
                    <a href="{{ $remabox->link }}" target="_blank"
                       class="block text-indigo-600 hover:underline">🔗 Lien externe</a>
                @endif
            </div>

            <!-- 🔹 Boutons Modifier / Supprimer -->
            <div class="flex flex-wrap justify-between items-center gap-3 mt-5">
                <a href="{{ route('admin.remabox.edit', $remabox) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg w-full sm:w-auto text-center transition duration-200">
                   ✏️ Modifier
                </a>

                <form action="{{ route('admin.remabox.destroy', $remabox) }}" method="POST"
                      onsubmit="return confirm('Supprimer ce contenu ?');"
                      class="w-full sm:w-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg w-full sm:w-auto transition duration-200">
                        🗑️ Supprimer
                    </button>
                </form>
            </div>
        </div>
        @empty
        <p class="text-gray-600">Aucun contenu ajouté pour l’instant.</p>
        @endforelse
    </div>

    <!-- 🔹 Pagination -->
    <div class="mt-6">
        {{ $remaboxes->links() }}
    </div>
</div>
@endsection
