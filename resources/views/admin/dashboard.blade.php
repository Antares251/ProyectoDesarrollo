<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Administración') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; text-align: center; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; height: 85vh; flex-direction: row;">
        <div style="width: 350px; min-width: 300px; overflow-y: auto; background-color: white; border-right: 1px solid #e5e7eb; padding: 1rem; display: flex; flex-direction: column; gap: 1.5rem;">
            
            <button onclick="document.getElementById('statsModal').style.display='flex'" 
                    style="width: 100%; background-color: #7c3aed; color: white; padding: 10px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                 Ver Resumen
            </button>

            <div style="background-color: #eff6ff; padding: 1rem; border-radius: 0.5rem; border: 1px solid #bfdbfe;">
                <h3 style="font-weight: bold; color: #1e40af; margin-bottom: 0.5rem;">Reportar Fuga</h3>
                <form action="{{ route('reportes.store') }}" method="POST">
                    @csrf
                    <input type="text" id="direccion" name="direccion" placeholder="Clic en el mapa..." style="width: 100%; padding: 5px; margin-bottom: 5px; border: 1px solid #ccc; border-radius: 4px; background: white;" required>
                    <textarea name="descripcion" placeholder="Descripción..." style="width: 100%; border: 1px solid #ccc; border-radius: 4px; padding: 5px;" required></textarea>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-top: 5px;">
                        <input type="text" id="lat" name="latitud" placeholder="Lat" style="width: 100%; font-size: 12px; background: #f3f4f6; border: 1px solid #ccc;" readonly required>
                        <input type="text" id="lng" name="longitud" placeholder="Lng" style="width: 100%; font-size: 12px; background: #f3f4f6; border: 1px solid #ccc;" readonly required>
                    </div>
                    <button type="submit" style="width: 100%; background-color: #2563eb; color: white; padding: 8px; border-radius: 4px; font-weight: bold; cursor: pointer; border: none; margin-top: 5px;">Guardar</button>
                </form>
            </div>

            <hr>

            <div style="flex-grow: 1;">
                <h3 style="font-weight: bold; margin-bottom: 10px;">Pendientes</h3>
                @if($reportes->isEmpty())
                    <div style="text-align: center; padding: 20px; background-color: #f9fafb; border: 2px dashed #e5e7eb;">
                        <p style="color: #6b7280;">Todo reparado.</p>
                    </div>
                @else
                    @foreach($reportes as $reporte)
                        <div style="background: white; border: 1px solid #e5e7eb; padding: 10px; margin-bottom: 10px; border-radius: 8px;">
                            <div style="cursor: pointer;" onclick="verEnMapa({{ $reporte->latitud }}, {{ $reporte->longitud }}, '{{ $reporte->direccion }}<br>{{ $reporte->descripcion }}')">
                                <strong style="color: #dc2626;">#{{ $reporte->id }}</strong> <span style="font-size: 11px;">{{ $reporte->direccion }}</span>
                                <span style="font-size: 10px; color: #6b7280; float: right;">{{ $reporte->created_at->diffForHumans() }}</span>
                                <p style="font-size: 13px; margin: 5px 0;">{{ $reporte->descripcion }}</p>
                            </div>
                            <div style="text-align: right; margin-top: 8px; border-top: 1px solid #f3f4f6; padding-top: 5px;">
                                <form action="{{ route('reportes.resolver', $reporte->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <button type="submit" onclick="event.stopPropagation()" style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; padding: 4px 10px; border-radius: 15px; font-size: 11px; font-weight: bold; cursor: pointer;">✅ Reparado</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div style="background-color: #1f2937; padding: 15px; border-radius: 8px; color: white;">
                <h3 style="font-weight: bold; font-size: 12px; margin-bottom: 10px;">NUEVO ADMIN</h3>
                <form action="{{ route('admin.create') }}" method="POST">
                    @csrf
                    <input type="text" name="name" placeholder="Nombre" style="width: 100%; padding: 5px; margin-bottom: 5px; border: none;" required>
                    <input type="email" name="email" placeholder="Email" style="width: 100%; padding: 5px; margin-bottom: 5px; border: none;" required>
                    <input type="password" name="password" placeholder="Contraseña" style="width: 100%; padding: 5px; margin-bottom: 10px; border: none;" required>
                    <button style="width: 100%; background-color: #4b5563; color: white; border: 1px solid #6b7280; padding: 5px; border-radius: 4px; font-weight: bold; cursor: pointer;">+ Registrar</button>
                </form>
            </div>
        </div>

        <div style="flex-grow: 1; position: relative;">
            <div id="map" style="width: 100%; height: 100%; min-height: 500px;"></div>
        </div>
    </div>

    <div id="statsModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: white; width: 90%; max-width: 800px; padding: 20px; border-radius: 10px; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                <h2 style="font-size: 20px; font-weight: bold;">📊 Resumen</h2>
                <button onclick="document.getElementById('statsModal').style.display='none'" style="cursor: pointer; border: none; background: none; font-size: 20px;">&times;</button>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; text-align: center;">
                <div style="background: #eff6ff; padding: 10px;"><b>TOTAL</b><br>{{ $stats['total_historico'] }}</div>
                <div style="background: #ecfdf5; padding: 10px;"><b>EFICACIA</b><br>{{ $stats['eficacia'] }}%</div>
                <div style="background: #fef2f2; padding: 10px;"><b>PENDIENTES</b><br>{{ $stats['pendientes'] }}</div>
            </div>
            <table style="width: 100%; border-collapse: collapse;">
                <tr><td style="border: 1px solid #ddd; padding: 8px;">Esta Semana</td><td style="border: 1px solid #ddd; padding: 8px;"><b>{{ $stats['semana'] }}</b></td></tr>
                <tr><td style="border: 1px solid #ddd; padding: 8px;">Este Mes</td><td style="border: 1px solid #ddd; padding: 8px;"><b>{{ $stats['mes'] }}</b></td></tr>
                <tr><td style="border: 1px solid #ddd; padding: 8px;">Este Año</td><td style="border: 1px solid #ddd; padding: 8px;"><b>{{ $stats['anio'] }}</b></td></tr>
            </table>
            <div style="margin-top: 20px; text-align: right;"><button onclick="document.getElementById('statsModal').style.display='none'" style="background: #333; color: white; padding: 5px 15px; border: none; cursor: pointer;">Cerrar</button></div>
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
             .bindPopup(`<div style="text-align:center;"><b style="color:red">#${r.id}</b><br><b>${r.direccion}</b><br>${r.descripcion}</div>`);
        });

        function verEnMapa(lat, lng, desc) {
            map.flyTo([lat, lng], 17, { duration: 1.5 });
            setTimeout(() => { L.popup().setLatLng([lat, lng]).setContent(desc).openOn(map); }, 1500);
        }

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
                .catch(error => { document.getElementById('direccion').value = "Ubicación manual"; });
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