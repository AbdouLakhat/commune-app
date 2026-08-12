<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nouveau Signalement
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        <form method="POST" action="{{ route('signalements.store') }}" enctype="multipart/form-data" id="signalementForm">
            @csrf

            <div class="mb-4">
                <label class="block font-medium">Description</label>
                <textarea name="description" class="w-full border rounded p-2"></textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Catégorie</label>
                <input type="text" name="categorie" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Cliquez sur la carte pour indiquer l'emplacement</label>
                <div id="map" style="height: 400px;" class="rounded border"></div>
                <input type="hidden" name="geometrie" id="geometrie">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Photo</label>
                <input type="file" name="photo" class="w-full border rounded p-2">
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Enregistrer
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const map = L.map('map').setView([14.6928, -17.4467], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let marker = null;

            map.on('click', function (event) {
                if (marker) {
                    map.removeLayer(marker);
                }
                marker = L.marker(event.latlng).addTo(map);

                const geoJson = marker.toGeoJSON().geometry;
                document.getElementById('geometrie').value = JSON.stringify(geoJson);
            });
        });
    </script>
</x-app-layout>
