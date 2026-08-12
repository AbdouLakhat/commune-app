<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Carte de la Commune
        </h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto">
        <div class="mb-4 bg-white border rounded p-4">
            <label class="block font-medium mb-2">Importer un fichier GeoJSON</label>
            <input type="file" id="fichierGeoJson" accept=".geojson,.json" class="border rounded p-2">
        </div>

        <div id="map" style="height: 600px;" class="rounded border"></div>
    </div>

    @php
        $zonesJson = $zones->map(fn($z) => [
            'nom' => $z->nom,
            'type' => $z->type,
            'geometrie' => json_decode($z->geometrie),
        ]);

        $equipementsJson = $equipements->map(fn($e) => [
            'nom' => $e->nom,
            'categorie' => $e->categorie,
            'geometrie' => json_decode($e->geometrie),
        ]);

        $signalementsJson = $signalements->map(fn($s) => [
            'description' => $s->description,
            'statut' => $s->statut,
            'geometrie' => json_decode($s->geometrie),
        ]);
    @endphp

    <script>
        const zonesData = @json($zonesJson);
        const equipementsData = @json($equipementsJson);
        const signalementsData = @json($signalementsJson);

        document.addEventListener('DOMContentLoaded', function () {
            const map = L.map('map').setView([14.6928, -17.4467], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            function couleurSelonType(type) {
                if (type === 'quartier') return '#16a34a';
                if (type === 'zone à risque') return '#dc2626';
                if (type === 'zone inondable') return '#2563eb';
                if (type === 'espace vert') return '#65a30d';
                return '#6b7280';
            }

            zonesData.forEach(zone => {
                L.geoJSON(zone.geometrie, {
                    style: { color: couleurSelonType(zone.type), fillOpacity: 0.3 }
                })
                    .bindPopup(`<strong>${zone.nom}</strong><br>Type : ${zone.type}`)
                    .addTo(map);
            });

            equipementsData.forEach(eq => {
                L.geoJSON(eq.geometrie)
                    .bindPopup(`<strong>${eq.nom}</strong><br>${eq.categorie}`)
                    .addTo(map);
            });

            const signalementCluster = L.markerClusterGroup();

            signalementsData.forEach(sig => {
                const layer = L.geoJSON(sig.geometrie, {
                    pointToLayer: (feature, latlng) => L.circleMarker(latlng, { color: 'red' })
                }).bindPopup(`<strong>${sig.description}</strong><br>Statut : ${sig.statut}`);

                signalementCluster.addLayer(layer);
            });

            map.addLayer(signalementCluster);
            const heatPoints = signalementsData.map(sig => [
                sig.geometrie.coordinates[1],
                sig.geometrie.coordinates[0],
                0.5
            ]);

            const heatLayer = L.heatLayer(heatPoints, { radius: 25 });

            const overlayLayers = {
                "Signalements (clusters)": signalementCluster,
                "Heatmap Signalements": heatLayer
            };

            L.control.layers(null, overlayLayers).addTo(map);
            L.GeometryUtil.readableArea = function (area, isMetric, precision) {
                precision = L.Util.extend({}, { km: 2, ha: 2, m: 0 }, precision);

                if (area >= 1000000) {
                    return (area * 0.000001).toFixed(precision.km) + ' km²';
                } else if (area >= 10000) {
                    return (area * 0.0001).toFixed(precision.ha) + ' ha';
                } else {
                    return area.toFixed(precision.m) + ' m²';
                }
            };
            const mesureItems = new L.FeatureGroup();
            map.addLayer(mesureItems);

            const mesureControl = new L.Control.Draw({
                position: 'topleft',
                draw: {
                    polyline: {
                        metric: true,
                        shapeOptions: { color: '#16a34a' }
                    },
                    polygon: {
                        showArea: true,
                        metric: true,
                        shapeOptions: { color: '#16a34a' }
                    },
                    marker: false,
                    rectangle: false,
                    circle: false,
                    circlemarker: false,
                },
                edit: {
                    featureGroup: mesureItems,
                }
            });
            map.addControl(mesureControl);

            map.on(L.Draw.Event.CREATED, function (event) {
                const layer = event.layer;
                mesureItems.addLayer(layer);

                let texte = '';

                if (event.layerType === 'polyline') {
                    const points = layer.getLatLngs();
                    let distance = 0;
                    for (let i = 0; i < points.length - 1; i++) {
                        distance += points[i].distanceTo(points[i + 1]);
                    }
                    texte = 'Distance : ' + distance.toFixed(0) + ' m';
                }

                if (event.layerType === 'polygon') {
                    const points = layer.getLatLngs()[0];
                    const surface = L.GeometryUtil.geodesicArea(points);
                    texte = 'Surface : ' + L.GeometryUtil.readableArea(surface, true);
                }

                layer.bindPopup(texte);
            });
            document.getElementById('fichierGeoJson').addEventListener('change', function (event) {
                const fichier = event.target.files[0];
                if (!fichier) return;

                const lecteur = new FileReader();

                lecteur.onload = function (e) {
                    const contenu = JSON.parse(e.target.result);

                    const coucheImportee = L.geoJSON(contenu, {
                        style: { color: '#9333ea', fillOpacity: 0.3 },
                        onEachFeature: function (feature, layer) {
                            let texte = '<strong>Donnée importée</strong>';

                            if (feature.properties) {
                                for (const cle in feature.properties) {
                                    texte += '<br>' + cle + ' : ' + feature.properties[cle];
                                }
                            }

                            layer.bindPopup(texte);
                        }
                    }).addTo(map);

                    map.fitBounds(coucheImportee.getBounds());
                };

                lecteur.readAsText(fichier);
            });
        });
    </script>
</x-app-layout>
