<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des Zones
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        @if (in_array(Auth::user()->role, ['agent', 'admin']))
            <a href="{{ route('zones.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 hover:shadow-lg transition-all duration-200 inline-block">
                + Nouvelle Zone
            </a>
        @endif

            <table class="w-full mt-4 bg-white rounded-lg shadow-md overflow-hidden">
                <thead>
                <tr class="bg-green-700 text-white text-left">
                    <th class="p-3">Nom</th>
                    <th class="p-3">Type</th>
                    <th class="p-3">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($zones as $zone)
                    <tr class="border-t hover:bg-green-50 transition-colors duration-150">
                        <td class="p-3">{{ $zone->nom }}</td>
                        <td class="p-3">{{ $zone->type }}</td>
                        <td class="p-3">
                            <a href="{{ route('zones.show', $zone) }}" class="text-green-700 hover:underline">Voir</a>
                            @if (in_array(Auth::user()->role, ['agent', 'admin']))
                                |
                                <a href="{{ route('zones.edit', $zone) }}" class="text-green-700 hover:underline">Modifier</a> |
                                <form method="POST" action="{{ route('zones.destroy', $zone) }}" class="inline" onsubmit="return confirm('Supprimer cette zone ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
    </div>
</x-app-layout>
