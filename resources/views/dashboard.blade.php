<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reportar Fugas') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; text-align: center; font-weight: bold; border-bottom: 1px solid #a7f3d0;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; height: 85vh; flex-direction: row; background-color: #f3f4f6;">
        
        <div style="width: 350px; min-width: 320px; background-color: white; border-right: 1px solid #e5e7eb; padding: 2rem; display: flex; flex-direction: column; overflow-y: auto;">
            
            <div style="margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.25rem; font-weight: bold; color: #111827; margin-bottom: 0.5rem;">Nuevo Reporte</h3>
                <p style="font-size: 0.875rem; color: #6b7280;">Haz clic en el mapa para obtener la dirección exacta.</p>
            </div>

            <form action="{{ route('reportes.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                @csrf

                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Dirección / Ubicación</label>
                    <input type="text" id="direccion" name="direccion" placeholder="Selecciona en el mapa..." 
                           style="width: 100%; border: 1px solid #d1d5db; border-radius: 0.375rem; padding: 0.5rem; background-color: #f9fafb;" required>
                </div>

                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Descripción del Problema</label>
                    <textarea name="descripcion" rows="5" placeholder="Ej: Fuga de agua potable..." 
                              style="width: 100%; border: 1px solid #d1d5db; border-radius: 0.375rem; padding: 0.5rem;" required></textarea>
                </div>

                <div style="background-color: #eff6ff; padding: 1rem; border-radius: 0.5rem; border: 1px solid #bfdbfe;">
                    <p style="font-size: 0.75rem; color: #1e40af; font-weight: bold; margin-bottom: 0.5rem;">GPS:</p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                        <input type="text" id="lat" name="latitud" placeholder="Latitud" readonly 
                               style="width: 100%; background-color: #f9fafb; border: 1px solid #d1d5db; border-radius: 0.25rem; padding: 0.25rem; font-size: 0.75rem;">
                        <input type="text" id="lng" name="longitud" placeholder="Longitud" readonly 
                               style="width: 100%; background-color: #f9fafb; border: 1px solid #d1d5db; border-radius: 0.25rem; padding: 0.25rem; font-size: 0.75rem;">
                    </div>
                </div>

                <button type="submit" style="background-color: #2563eb; color: white; font-weight: bold; padding: 0.75rem; border-radius: 0.375rem; border: none; cursor: pointer; margin-top: 1rem;">
                    Enviar Reporte
                </button>
            </form>
        </div>

        <div style="flex-grow: 1; position: relative;">
            <div id="map" style="width: 100%; height: 100%; min-height: 500px;"></div>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

    <script>
        var map = L.map('map').setView([25.54, -103.40], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);

        var reportes = @json($reportes);
        var redIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        reportes.forEach(r => {
            L.marker([r.latitud, r.longitud], {icon: redIcon}).addTo(map)
             .bindPopup(`<b>${r.direccion}</b><br>${r.descripcion}`);
        });

        var markerDraft;

        var geocoder = L.Control.Geocoder.nominatim({ geocodingQueryParams: { countrycodes: 'mx' } });
        L.Control.geocoder({
            geocoder: geocoder,
            defaultMarkGeocode: false,
            placeholder: "Buscar calle...",
            errorMessage: "No encontrado"
        })
        .on('markgeocode', function(e) {
            updateLocation(e.geocode.center, e.geocode.name);
            map.setView(e.geocode.center, 18);
        })
        .addTo(map);

        map.on('click', function(e) {

            updateLocation(e.latlng, "Buscando calle...");


            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${e.latlng.lat}&lon=${e.latlng.lng}`)
                .then(response => response.json())
                .then(data => {

                    var direccion = data.display_name ? data.display_name : "Ubicación seleccionada";

                    document.getElementById('direccion').value = direccion;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('direccion').value = "Ubicación manual (Error al obtener nombre)";
                });
        });

        function updateLocation(latlng, text) {
            if(markerDraft) map.removeLayer(markerDraft);
            markerDraft = L.marker(latlng).addTo(map);
            document.getElementById('lat').value = latlng.lat;
            document.getElementById('lng').value = latlng.lng;
            if(text) document.getElementById('direccion').value = text;
        }
    </script>
</x-app-layout>