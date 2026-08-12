<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Signalement : {{ $signalement->categorie }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto">
        @if ($signalement->photo)
            <img src="{{ asset('storage/' . $signalement->photo) }}" class="w-64 rounded mb-4">
        @endif

        <p><strong>Description :</strong> {{ $signalement->description }}</p>
        <p><strong>Statut :</strong> {{ $signalement->statut }}</p>
        <p><strong>Créé par :</strong> {{ $signalement->utilisateur->name }}</p>
        <p><strong>Géométrie :</strong> {{ $signalement->geometrie }}</p>

        <a href="{{ route('signalements.index') }}" class="text-green-600 mt-4 inline-block">
            ← Retour à la liste
        </a>
    </div>
</x-app-layout>
