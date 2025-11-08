@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <!-- 🔹 En-tête responsive -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-8 space-y-4 sm:space-y-0">
            <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4 space-y-3 sm:space-y-0">
                <!-- Bouton Tableau de bord -->
                <a href="{{ route('admin.dashboard') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl shadow-md transition duration-300 flex items-center justify-center border border-gray-500 w-full sm:w-auto">
                   <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                </a>

                <h1 class="text-2xl sm:text-3xl font-bold text-indigo-600 text-center sm:text-left">
                    📋 Gestion des Prestations
                </h1>
            </div>

            <!-- Bouton Ajouter -->
            <div class="flex justify-center sm:justify-end">
                <a href="{{ route('admin.prestations.create') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl shadow-lg transition duration-300 flex items-center justify-center w-full sm:w-auto">
                   <i class="fas fa-plus mr-2"></i> Nouvelle prestation
                </a>
            </div>
        </div>

        <!-- 🔹 Message de succès -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl text-center text-sm sm:text-base">
                {{ session('success') }}
            </div>
        @endif

        <!-- 🔹 Tableau responsive -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700 uppercase tracking-wider">Titre</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-4 text-right font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($prestations as $prestation)
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="px-6 py-4 text-gray-900">{{ $prestation->id }}</td>
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $prestation->titre }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ Str::limit($prestation->description, 60) }}</td>
                                <td class="px-6 py-4">
                                    @if($prestation->is_published)
                                        <span class="px-3 py-1 inline-flex text-xs font-semibold rounded-full bg-green-100 text-green-800">Publié</span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">Brouillon</span>
                                    @endif
                                </td>

                                <!-- ✅ Boutons bien espacés -->
                                <td class="px-6 py-4 text-right">
                                    <div class="flex flex-col sm:flex-row sm:justify-end sm:space-x-3 space-y-2 sm:space-y-0">
                                        <a href="{{ route('admin.prestations.edit', $prestation->id) }}"
                                           class="inline-flex items-center justify-center px-3 py-2 bg-blue-500 text-white text-xs sm:text-sm font-medium rounded-lg shadow hover:bg-blue-600 transition duration-200">
                                           <i class="fas fa-edit mr-1"></i> Modifier
                                        </a>

                                        <form action="{{ route('admin.prestations.destroy', $prestation->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Voulez-vous vraiment supprimer cette prestation ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center px-3 py-2 bg-red-500 text-white text-xs sm:text-sm font-medium rounded-lg shadow hover:bg-red-600 transition duration-200">
                                                <i class="fas fa-trash mr-1"></i> Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                                    <p class="text-lg">Aucune prestation pour le moment.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
