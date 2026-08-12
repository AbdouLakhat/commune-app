<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier le Signalement
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        @if ($signalement->photo)
            <img src="{{ asset('storage/' . $signalement->photo) }}" class="w-32 rounded mb-4">
        @endif

        <form method="POST" action="{{ route('signalements.update', $signalement) }}" enctype="multipart/form-data" id="signalementForm">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-medium">Description</label>
                <textarea name="description" class="w-full border rounded p-2">{{ $signalement->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Catégorie</label>
                <input type="text" name="categorie" value="{{ $signalement->categorie }}" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Cliquez sur la carte pour déplacer l'emplacement</label>
                <div id="map" style="height: 400px;" class="rounded border"></div>
                <input type="hidden" name="geometrie" id="geometrie" value="{{ $signalement->geometrie }}">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Statut</label>
                <select name="statut" class="w-full border rounded p-2">
                    <option value="en attente" {{ $signalement->statut === 'en attente' ? 'selected' : '' }}>En attente</option>
                    <option value="traité" {{ $signalement->statut === 'traité' ? 'selected' : '' }}>Traité</option>
                    <option value="clôturé" {{ $signalement->statut === 'clôturé' ? 'selected' : '' }}>Clôturé</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Nouvelle photo (optionnel)</label>
                <input type="file" name="photo" class="w-full border rounded p-2">
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Mettre à jour
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const existingGeometrie = @json($signalement->geometrie);
            const geoJsonData = JSON.parse(existingGeometrie);

            const map = L.map('map').setView([geoJsonData.coordinates[1], geoJsonData.coordinates[0]], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let marker = L.marker([geoJsonData.coordinates[1], geoJsonData.coordinates[0]]).addTo(map);

            map.on('click', function (event) {
                map.removeLayer(marker);
                marker = L.marker(event.latlng).addTo(map);

                const geoJson = marker.toGeoJSON().geometry;
                document.getElementById('geometrie').value = JSON.stringify(geoJson);
            });
        });
    </script>
</x-app-layout>
