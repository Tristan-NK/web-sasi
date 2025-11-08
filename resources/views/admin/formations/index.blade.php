@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-900 py-10 px-3 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        {{-- 🔙 Bouton Retour au tableau de bord --}}
        <div class="mb-6">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center bg-slate-800 hover:bg-slate-700 text-white px-4 sm:px-5 py-2.5 rounded-xl border border-slate-600 shadow-md transition duration-300 text-sm sm:text-base">
                <i class="fas fa-arrow-left mr-2 text-blue-400"></i>
                Retour au tableau de bord
            </a>
        </div>

        <!-- ✅ Header responsive -->
        <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-8 gap-4">
            <h1 class="text-2xl sm:text-3xl font-bold text-white text-center sm:text-left">🎓 Gestion des Formations</h1>

            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
                <a href="{{ route('admin.formations.inscriptions') }}"
                   class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 sm:px-6 sm:py-3 rounded-xl shadow-lg transition duration-300 flex items-center justify-center text-sm sm:text-base">
                   <i class="fas fa-users mr-2"></i> Voir les inscriptions
                </a>
                <a href="{{ route('admin.formations.create') }}"
                   class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 sm:px-6 sm:py-3 rounded-xl shadow-lg transition duration-300 flex items-center justify-center text-sm sm:text-base">
                   <i class="fas fa-plus mr-2"></i> Nouvelle formation
                </a>
            </div>
        </div>

        <!-- ✅ Message de succès -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-900 border border-green-600 text-green-300 rounded-xl text-center text-sm sm:text-base">
                {{ session('success') }}
            </div>
        @endif

        <!-- ✅ Tableau des formations -->
        <div class="bg-slate-800 rounded-2xl shadow-xl overflow-hidden border border-slate-700">
            <div class="p-5 sm:p-6 border-b border-slate-700">
                <h2 class="text-lg sm:text-xl font-semibold text-white flex items-center justify-center sm:justify-start">
                    <i class="fas fa-graduation-cap mr-2 text-blue-400"></i>
                    Liste des formations ({{ $formations->count() }})
                </h2>
            </div>

            @if($formations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm sm:text-base">
                        <thead class="bg-slate-700">
                            <tr>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-heading mr-1"></i> Titre
                                </th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-map-marker-alt mr-1"></i> Lieu
                                </th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-calendar mr-1"></i> Dates
                                </th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-left font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-eye mr-1"></i> Statut
                                </th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-center font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-cogs mr-1"></i> Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-600">
                            @foreach($formations as $formation)
                                <tr class="hover:bg-slate-700 transition duration-200">
                                    <td class="px-4 sm:px-6 py-3 sm:py-4">
                                        <div class="text-sm font-medium text-white">{{ $formation->titre }}</div>
                                        @if($formation->description)
                                            <div class="text-xs text-slate-400 mt-1 line-clamp-2">{{ Str::limit($formation->description, 50) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-300">
                                        {{ $formation->lieu }}
                                    </td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-slate-300">
                                        {{ \Carbon\Carbon::parse($formation->date_debut)->format('d/m/Y') }}
                                        @if($formation->date_fin)
                                            <div class="text-xs text-slate-400">au {{ \Carbon\Carbon::parse($formation->date_fin)->format('d/m/Y') }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs sm:text-sm font-medium {{ $formation->is_active ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }}">
                                            <i class="fas fa-{{ $formation->is_active ? 'check-circle' : 'times-circle' }} mr-1"></i>
                                            {{ $formation->is_active ? 'En ligne' : 'Hors ligne' }}
                                        </span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-center">
                                        <div class="flex flex-wrap justify-center gap-2">
                                            <a href="{{ route('admin.formations.edit', $formation->id) }}"
                                               class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg shadow transition duration-200 text-xs sm:text-sm flex items-center justify-center">
                                               <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.formations.toggle', $formation->id) }}" method="POST" onsubmit="return confirm('Changer le statut de cette formation ?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1 rounded-lg text-white text-xs sm:text-sm {{ $formation->is_published ? 'bg-green-600 hover:bg-green-500' : 'bg-gray-500 hover:bg-gray-400' }}">
                                                    {{ $formation->is_published ? '✅ Active' : '🚫 Inactive' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.formations.destroy', $formation->id) }}" method="POST" onsubmit="return confirm('Supprimer cette formation ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded-lg shadow transition duration-200 text-xs sm:text-sm flex items-center justify-center">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12 px-4">
                    <i class="fas fa-graduation-cap text-6xl text-slate-400 mb-4"></i>
                    <h3 class="text-xl font-medium text-white mb-2">Aucune formation</h3>
                    <p class="text-slate-400 mb-6">Commencez par créer votre première formation.</p>
                    <a href="{{ route('admin.formations.create') }}"
                       class="inline-flex items-center bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300">
                       <i class="fas fa-plus mr-2"></i> Créer une formation
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
