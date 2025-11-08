@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-3 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <!-- 🔹 En-tête -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-8 gap-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-4 text-center sm:text-left">
                <a href="{{ route('admin.dashboard') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow-md transition duration-300 flex items-center justify-center border border-gray-500 text-sm sm:text-base">
                   <i class="fas fa-tachometer-alt mr-2"></i> Tableau de bord
                </a>

                <h1 class="text-2xl sm:text-3xl font-bold text-indigo-600 mt-2 sm:mt-0">
                    📞 Gestion des Contacts
                </h1>
            </div>

            <div class="text-sm text-gray-600 text-center sm:text-right">
                <i class="fas fa-envelope mr-1"></i>
                {{ $contacts->total() }} message{{ $contacts->total() > 1 ? 's' : '' }}
            </div>
        </div>

        <!-- ✅ Message de succès -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl text-center text-sm sm:text-base">
                {{ session('success') }}
            </div>
        @endif

        <!-- ✅ Tableau -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm sm:text-base">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider">Nom</th>
                            <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                            <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider">Téléphone</th>
                            <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider">Message</th>
                            <th class="px-4 sm:px-6 py-3 text-left font-semibold text-gray-700 uppercase tracking-wider">Envoyé le</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($contacts as $contact)
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="px-4 sm:px-6 py-4 text-gray-900 font-medium">
                                    <i class="fas fa-user mr-2 text-gray-400"></i>{{ $contact->nom }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-gray-900">
                                    <i class="fas fa-envelope mr-2 text-gray-400"></i>{{ $contact->email }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-gray-700">
                                    <i class="fas fa-phone mr-2 text-gray-400"></i>{{ $contact->phone ?: '-' }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-gray-700 max-w-[160px] sm:max-w-xs">
                                    <div class="truncate" title="{{ $contact->message }}">
                                        {{ Str::limit($contact->message, 50) }}
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-gray-700 whitespace-nowrap">
                                    <i class="fas fa-calendar mr-2 text-gray-400"></i>{{ $contact->created_at->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                                    <p class="text-lg">Aucun message de contact pour le moment.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ✅ Pagination -->
        @if($contacts->hasPages())
            <div class="mt-6 flex justify-center">
                {{ $contacts->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
