<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $equipement->nom }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto">
        @if ($equipement->photo)
            <img src="{{ asset('storage/' . $equipement->photo) }}" class="w-64 rounded mb-4">
        @endif

        <p><strong>Catégorie :</strong> {{ $equipement->categorie }}</p>
        <p><strong>Géométrie :</strong> {{ $equipement->geometrie }}</p>

        <a href="{{ route('equipements.index') }}" class="text-green-600 mt-4 inline-block">
            ← Retour à la liste
        </a>
    </div>
</x-app-layout>
