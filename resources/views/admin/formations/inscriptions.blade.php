@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-slate-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <div class="flex justify-between items-center mb-8">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.dashboard') }}"
                   class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center border border-slate-600">
                   <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                </a>
                <h1 class="text-3xl font-bold text-white">📋 Inscriptions aux Formations</h1>
            </div>
            <a href="{{ route('admin.formations.index') }}"
               class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center border border-slate-600">
               <i class="fas fa-arrow-left mr-2"></i> Retour aux formations
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-900 border border-green-600 text-green-300 rounded-xl text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-slate-800 rounded-2xl shadow-xl overflow-hidden border border-slate-700">
            <div class="p-6 border-b border-slate-700">
                <h2 class="text-xl font-semibold text-white flex items-center">
                    <i class="fas fa-users mr-2 text-blue-400"></i>
                    Liste des inscriptions ({{ $inscriptions->count() }})
                </h2>
            </div>

            @if($inscriptions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-700">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-user mr-1"></i> Utilisateur
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-envelope mr-1"></i> Email
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-graduation-cap mr-1"></i> Formation
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-calendar mr-1"></i> Date d'inscription
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-slate-300 uppercase tracking-wider">
                                    <i class="fas fa-clock mr-1"></i> Statut
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-600">
                            @foreach($inscriptions as $inscription)
                                <tr class="hover:bg-slate-700 transition duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                                    <span class="text-white font-medium text-sm">
                                                        {{ substr($inscription->nom ?? $inscription->user_name ?? 'N', 0, 1) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-white">
                                                    {{ $inscription->nom ?? $inscription->user_name ?? 'Utilisateur inconnu' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-slate-300">
                                            {{ $inscription->email ?? $inscription->user_email ?? 'Non spécifié' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-white font-medium">
                                            {{ $inscription->formation_titre ?? 'Formation inconnue' }}
                                        </div>
                                        @if($inscription->sujet)
                                            <div class="text-xs text-slate-400 mt-1">
                                                Sujet: {{ $inscription->sujet }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-slate-300">
                                            {{ \Carbon\Carbon::parse($inscription->created_at)->format('d/m/Y H:i') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $inscription->date_debut ? 'bg-green-900 text-green-300' : 'bg-yellow-900 text-yellow-300' }}">
                                            <i class="fas fa-{{ $inscription->date_debut ? 'check-circle' : 'clock' }} mr-1"></i>
                                            {{ $inscription->date_debut ? 'Confirmée' : 'En attente' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Statistiques -->
                <div class="bg-slate-700 px-6 py-4 border-t border-slate-600">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-400">{{ $inscriptions->count() }}</div>
                            <div class="text-sm text-slate-300">Total inscriptions</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-400">
                                {{ $inscriptions->whereNotNull('date_debut')->count() }}
                            </div>
                            <div class="text-sm text-slate-300">Inscriptions confirmées</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-yellow-400">
                                {{ $inscriptions->whereNull('date_debut')->count() }}
                            </div>
                            <div class="text-sm text-slate-300">En attente</div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-users text-6xl text-slate-400 mb-4"></i>
                    <h3 class="text-xl font-medium text-white mb-2">Aucune inscription</h3>
                    <p class="text-slate-400">Les inscriptions aux formations apparaîtront ici en temps réel.</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
