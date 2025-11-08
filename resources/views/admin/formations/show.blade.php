<section class="py-12 bg-gray-50">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Inscription à la formation : 
                <span class="text-blue-600">{{ $formation->titre }}</span>
            </h2>
            <a href="{{ route('formation.index') }}"
               class="text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2 rounded-lg transition">
                ⬅ Retour
            </a>
        </div>

        {{-- ✅ Message de succès --}}
        @if (session('success'))
            <div class="mb-6 bg-green-100 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- 🚨 Erreurs de validation --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-100 text-red-800 px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('formation.store') }}" method="POST">
            @csrf
            <input type="hidden" name="formation_id" value="{{ $formation->id }}">

            {{-- 🔹 Nom et Numéro --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    @error('nom') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Numéro de téléphone</label>
                    <input type="text" name="numero" value="{{ old('numero') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    @error('numero') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- 🔹 Email et Formation --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse e-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
                    @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Formation</label>
                    <input type="text" value="{{ $formation->titre }}" readonly
                           class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-2">
                </div>
            </div>

            {{-- 🔹 Dates --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date de début</label>
                    <input type="text" value="{{ \Carbon\Carbon::parse($formation->date_debut)->format('d/m/Y') }}" readonly
                           class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Durée</label>
                    <input type="text" value="{{ $formation->duree }}" readonly
                           class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-2">
                </div>
            </div>

            {{-- 🔹 Message --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Message (facultatif)</label>
                <textarea name="message" rows="4"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">{{ old('message') }}</textarea>
                @error('message') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- 🔹 Bouton d’envoi --}}
            <div class="text-right">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
                    Envoyer
                </button>
            </div>
        </form>
    </div>
</section>
