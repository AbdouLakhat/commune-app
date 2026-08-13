<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion des utilisateurs
        </h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto">
        <table class="w-full mt-4 bg-white rounded-lg shadow-md overflow-hidden">
            <thead>
            <tr class="bg-green-700 text-white text-left">
                <th class="p-3">Nom</th>
                <th class="p-3">Email</th>
                <th class="p-3">Rôle actuel</th>
                <th class="p-3">Changer le rôle</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($utilisateurs as $utilisateur)
                <tr class="border-t hover:bg-green-50 transition-colors duration-150">
                    <td class="p-3">{{ $utilisateur->name }}</td>
                    <td class="p-3">{{ $utilisateur->email }}</td>
                    <td class="p-3">{{ $utilisateur->role }}</td>
                    <td class="p-3">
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
