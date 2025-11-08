@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <!-- 🔹 En-tête -->
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8 gap-4 md:gap-0">
            <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4 text-center sm:text-left">
                <!-- Bouton Tableau de bord -->
                <a href="{{ route('admin.dashboard') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2.5 rounded-xl shadow-md transition duration-300 flex items-center justify-center border border-gray-500">
                   <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                </a>

                <h1 class="text-2xl sm:text-3xl font-bold text-indigo-600 mt-3 sm:mt-0">
                    📧 Gestion des Newsletters
                </h1>
            </div>

            <div class="text-sm text-gray-600 text-center md:text-right">
                <i class="fas fa-users mr-1"></i> 
                {{ $newsletters->total() }} abonné{{ $newsletters->total() > 1 ? 's' : '' }}
            </div>
        </div>

        <!-- 🔹 Message succès -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- 🔹 Tableau -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">#</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Date d'inscription</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($newsletters as $index => $newsletter)
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $newsletters->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 break-words">
                                    <i class="fas fa-envelope mr-2 text-gray-400"></i>{{ $newsletter->email }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap">
                                    <i class="fas fa-calendar mr-2 text-gray-400"></i>{{ $newsletter->created_at->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-envelope-open text-4xl mb-4 text-gray-300"></i>
                                    <p class="text-lg">Aucun abonné pour le moment.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 🔹 Pagination -->
        @if($newsletters->hasPages())
            <div class="mt-6">
                {{ $newsletters->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
