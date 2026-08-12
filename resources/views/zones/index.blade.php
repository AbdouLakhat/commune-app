<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des Zones
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        @if (in_array(Auth::user()->role, ['agent', 'admin']))
            <a href="{{ route('zones.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">
                + Nouvelle Zone
            </a>
        @endif

        <table class="w-full mt-4 bg-white border">
            <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">Nom</th>
                <th class="p-2">Type</th>
                <th class="p-2">Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($zones as $zone)
                <tr class="border-t">
                    <td class="p-2">{{ $zone->nom }}</td>
                    <td class="p-2">{{ $zone->type }}</td>
                    <td class="p-2">
                        <a href="{{ route('zones.show', $zone) }}">Voir</a>
                        @if (in_array(Auth::user()->role, ['agent', 'admin']))
                            |
                            <a href="{{ route('zones.edit', $zone) }}">Modifier</a> |
                            <form method="POST" action="{{ route('zones.destroy', $zone) }}" class="inline" onsubmit="return confirm('Supprimer cette zone ?')">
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
