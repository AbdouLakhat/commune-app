<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des utilisateurs
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto">
        <table class="w-full bg-white border">
            <thead>
            <tr class="bg-gray-100 text-left">
                <th class="p-2">Nom</th>
                <th class="p-2">Email</th>
                <th class="p-2">Rôle actuel</th>
                <th class="p-2">Changer le rôle</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($utilisateurs as $utilisateur)
                <tr class="border-t">
                    <td class="p-2">{{ $utilisateur->name }}</td>
                    <td class="p-2">{{ $utilisateur->email }}</td>
                    <td class="p-2">{{ $utilisateur->role }}</td>
                    <td class="p-2">
                        <form method="POST" action="{{ route('utilisateurs.updateRole', $utilisateur) }}" class="flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="role" class="border rounded px-2 py-1 pr-8 w-32">
                                <option value="citoyen" {{ $utilisateur->role === 'citoyen' ? 'selected' : '' }}>Citoyen</option>
                                <option value="agent" {{ $utilisateur->role === 'agent' ? 'selected' : '' }}>Agent</option>
                                <option value="admin" {{ $utilisateur->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded">
                                Valider
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
