<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des Signalements
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <a href="{{ route('signalements.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 hover:shadow-lg transition-all duration-200 inline-block">
            + Nouveau Signalement
        </a>

        <table class="w-full mt-4 bg-white rounded-lg shadow-md overflow-hidden">
            <thead>
            <tr class="bg-green-700 text-white text-left">
                <th class="p-3">Photo</th>
                <th class="p-3">Description</th>
                <th class="p-3">Catégorie</th>
                <th class="p-3">Statut</th>
                <th class="p-3">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($signalements as $signalement)
                <tr class="border-t hover:bg-green-50 transition-colors duration-150">
                    <td class="p-3">
                        @if ($signalement->photo)
                            <img src="{{ asset('storage/' . $signalement->photo) }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <span class="text-gray-400">Aucune</span>
                        @endif
                    </td>
                    <td class="p-3">{{ Str::limit($signalement->description, 40) }}</td>
                    <td class="p-3">{{ $signalement->categorie }}</td>
                    <td class="p-3">{{ $signalement->statut }}</td>
                    <td class="p-3">
                        <a href="{{ route('signalements.show', $signalement) }}" class="text-green-700 hover:underline">Voir</a> |
                        <a href="{{ route('signalements.edit', $signalement) }}" class="text-green-700 hover:underline">Modifier</a> |
                        <form method="POST" action="{{ route('signalements.destroy', $signalement) }}" class="inline" onsubmit="return confirm('Supprimer ce signalement ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
