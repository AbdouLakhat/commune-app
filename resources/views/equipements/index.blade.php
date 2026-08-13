<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des Équipements
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        @if (in_array(Auth::user()->role, ['agent', 'admin']))
            <a href="{{ route('equipements.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 hover:shadow-lg transition-all duration-200 inline-block">
                + Nouvel Équipement
            </a>
        @endif

            <table class="w-full mt-4 bg-white rounded-lg shadow-md overflow-hidden">
            <thead>
            <tr class="bg-green-700 text-white text-left">
                <th class="p-3">Photo</th>
                <th class="p-3">Nom</th>
                <th class="p-3">Catégorie</th>
                <th class="p-3">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($equipements as $equipement)
                <tr class="border-t hover:bg-green-50 transition-colors duration-150">
                    <td class="p-3">
                        @if ($equipement->photo)
                            <img src="{{ asset('storage/' . $equipement->photo) }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <span class="text-gray-400">Aucune</span>
                        @endif
                    </td>
                    <td class="p-3">{{ $equipement->nom }}</td>
                    <td class="p-3">{{ $equipement->categorie }}</td>
                    <td class="p-3">
                        <a href="{{ route('equipements.show', $equipement) }}" class="text-green-700 hover:underline">Voir</a>
                        @if (in_array(Auth::user()->role, ['agent', 'admin']))
                            |
                            <a href="{{ route('equipements.edit', $equipement) }}" class="text-green-700 hover:underline">Modifier</a> |
                            <form method="POST" action="{{ route('equipements.destroy', $equipement) }}" class="inline" onsubmit="return confirm('Supprimer cet équipement ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
