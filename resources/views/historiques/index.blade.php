<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Historique des modifications
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto">
        <table class="w-full mt-4 bg-white rounded-lg shadow-md overflow-hidden">
            <thead>
            <tr class="bg-green-700 text-white text-left">
                <th class="p-3">Date</th>
                <th class="p-3">Utilisateur</th>
                <th class="p-3">Action</th>
                <th class="p-3">Type d'objet</th>
                <th class="p-3">ID objet</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($historiques as $historique)
                <tr class="border-t hover:bg-green-50 transition-colors duration-150">
                    <td class="p-3">{{ $historique->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-3">{{ $historique->utilisateur->name ?? 'Inconnu' }}</td>
                    <td class="p-3">{{ $historique->action }}</td>
                    <td class="p-3">{{ $historique->type_objet }}</td>
                    <td class="p-3">{{ $historique->id_objet }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
