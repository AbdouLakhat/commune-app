<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nouvelle Zone
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        <form method="POST" action="{{ route('zones.store') }}" id="zoneForm">
            @csrf

            <div class="mb-4">
                <label class="block font-medium">Nom</label>
                <input type="text" name="nom" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Type</label>
                <input type="text" name="type" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Description</label>
                <textarea name="description" class="w-full border rounded p-2"></textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Dessinez la zone sur la carte</label>
                <div id="map" style="height: 400px;" class="rounded border"></div>
                <input type="hidden" name="geometrie" id="geometrie">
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

            const drawnItems = new L.FeatureGroup();
            map.addLayer(drawnItems);

            const drawControl = new L.Control.Draw({
                draw: {
                    polygon: true,
                    marker: false,
                    polyline: false,
                    rectangle: false,
                    circle: false,
                    circlemarker: false,
                },
                edit: {
                    featureGroup: drawnItems,
                }
            });
            map.addControl(drawControl);

            map.on(L.Draw.Event.CREATED, function (event) {
                drawnItems.clearLayers();
                const layer = event.layer;
                drawnItems.addLayer(layer);

                document.getElementById('geometrie').value = JSON.stringify(layer.toGeoJSON().geometry);
            });
        });
    </script>
</x-app-layout>
