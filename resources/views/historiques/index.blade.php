<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Historique des modifications
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto">
        <table class="w-full bg-white border">
            <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">Date</th>
                <th class="p-2">Utilisateur</th>
                <th class="p-2">Action</th>
                <th class="p-2">Type d'objet</th>
                <th class="p-2">ID objet</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($historiques as $historique)
                <tr class="border-t">
                    <td class="p-2">{{ $historique->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-2">{{ $historique->utilisateur->name ?? 'Inconnu' }}</td>
                    <td class="p-2">{{ $historique->action }}</td>
                    <td class="p-2">{{ $historique->type_objet }}</td>
                    <td class="p-2">{{ $historique->id_objet }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
