<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier {{ $zone->nom }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        <form method="POST" action="{{ route('zones.update', $zone) }}" id="zoneForm">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-medium">Nom</label>
                <input type="text" name="nom" value="{{ $zone->nom }}" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Type</label>
                <input type="text" name="type" value="{{ $zone->type }}" class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Description</label>
                <textarea name="description" class="w-full border rounded p-2">{{ $zone->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Modifiez la zone sur la carte</label>
                <div id="map" style="height: 400px;" class="rounded border"></div>
                <input type="hidden" name="geometrie" id="geometrie" value="{{ $zone->geometrie }}">
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Mettre à jour
            </button>
        </form>

        <form method="POST" action="{{ route('zones.destroy', $zone) }}" class="mt-4" onsubmit="return confirm('Supprimer cette zone ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">
                Supprimer
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const existingGeometrie = @json($zone->geometrie);
            const geoJsonData = JSON.parse(existingGeometrie);

            const map = L.map('map').setView([14.6928, -17.4467], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const drawnItems = new L.FeatureGroup();
            map.addLayer(drawnItems);

            const existingLayer = L.geoJSON(geoJsonData);
            existingLayer.eachLayer(layer => drawnItems.addLayer(layer));
            map.fitBounds(drawnItems.getBounds());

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

            map.on(L.Draw.Event.EDITED, function (event) {
                event.layers.eachLayer(layer => {
                    document.getElementById('geometrie').value = JSON.stringify(layer.toGeoJSON().geometry);
                });
            });
        });
    </script>
</x-app-layout>
