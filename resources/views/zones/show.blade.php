<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $zone->nom }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto">
        <p><strong>Type :</strong> {{ $zone->type }}</p>
        <p><strong>Description :</strong> {{ $zone->description }}</p>
        <p><strong>Géométrie :</strong> {{ $zone->geometrie }}</p>

        <a href="{{ route('zones.index') }}" class="text-green-600 mt-4 inline-block">
            ← Retour à la liste
        </a>
    </div>
</x-app-layout>
