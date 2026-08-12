<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des Signalements
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <a href="{{ route('signalements.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">
            + Nouveau Signalement
        </a>

        <table class="w-full mt-4 bg-white border">
            <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">Photo</th>
                <th class="p-2">Description</th>
                <th class="p-2">Catégorie</th>
                <th class="p-2">Statut</th>
                <th class="p-2">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($signalements as $signalement)
                <tr class="border-t">
                    <td class="p-2">
                        @if ($signalement->photo)
                            <img src="{{ asset('storage/' . $signalement->photo) }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <span class="text-gray-400">Aucune</span>
                        @endif
                    </td>
                    <td class="p-2">{{ Str::limit($signalement->description, 40) }}</td>
                    <td class="p-2">{{ $signalement->categorie }}</td>
                    <td class="p-2">{{ $signalement->statut }}</td>
                    <td class="p-2">
                        <a href="{{ route('signalements.show', $signalement) }}">Voir</a> |
                        <a href="{{ route('signalements.edit', $signalement) }}">Modifier</a> |
                        <form method="POST" action="{{ route('signalements.destroy', $signalement) }}" class="inline" onsubmit="return confirm('Supprimer ce signalement ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
