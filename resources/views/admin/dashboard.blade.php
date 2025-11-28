<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Administración
        </h2>
    </x-slot>

    <style>
        :root { --primary: #2563eb; --danger: #ef4444; --success: #10b981; --bg: #f3f4f6; --card: #ffffff; }

        .admin-layout { display: flex; flex-direction: column; height: calc(100vh - 65px); background: var(--bg); }
        .panel { background: var(--card); border-right: 1px solid #e5e7eb; padding: 1.5rem; display: flex; flex-direction: column; overflow-y: auto; }
        .map-area { flex-grow: 1; position: relative; }
        
        @media (min-width: 768px) {
            .admin-layout { flex-direction: row; }
            .panel { width: 400px; min-width: 400px; }
        }

        /* Botones */
        .btn { padding: 0.6rem 1rem; border-radius: 6px; font-size: 0.85rem; font-weight: 600; cursor: pointer; border: none; transition: 0.2s; width: 100%; display: block; text-align: center; }
        .btn-stats { background: #111827; color: white; margin-bottom: 1.5rem; }
        .btn-save { background: var(--primary); color: white; margin-top: 0.5rem; }
        .btn-solve { background: white; border: 1px solid var(--border); color: var(--success); font-size: 0.75rem; padding: 0.3rem 0.8rem; border-radius: 20px; width: auto; display: inline-block; }
        .btn-solve:hover { background: var(--success); color: white; border-color: var(--success); }

        /* Tarjetas */
        .card-report { background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem; margin-bottom: 0.8rem; cursor: pointer; transition: 0.2s; }
        .card-report:hover { border-color: var(--primary); box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; }
        .badge-id { font-size: 0.75rem; font-weight: 800; color: var(--danger); background: #fef2f2; padding: 2px 6px; border-radius: 4px; }
        .time { font-size: 0.7rem; color: #9ca3af; }
        .card-body { font-size: 0.85rem; color: #374151; margin-bottom: 0.5rem; }
        .card-footer { border-top: 1px solid #f9fafb; padding-top: 0.5rem; text-align: right; }

        /* Inputs */
        .input-clean { width: 100%; border: 1px solid #e5e7eb; padding: 0.5rem; border-radius: 4px; font-size: 0.85rem; margin-bottom: 0.5rem; }
        
        /* Modal */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 9999; backdrop-filter: blur(2px); justify-content: center; align-items: center; }
        .modal-box { background: white; width: 90%; max-width: 600px; border-radius: 12px; padding: 2rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin: 1.5rem 0; }
        .stat-item { text-align: center; padding: 1rem; background: #f9fafb; border-radius: 8px; }
        .stat-val { font-size: 1.5rem; font-weight: 800; color: #111827; }
        .stat-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; color: #6b7280; }
        .table-clean { width: 100%; font-size: 0.85rem; border-collapse: collapse; }
        .table-clean td { padding: 0.8rem; border-bottom: 1px solid #f3f4f6; }
        .table-clean td:last-child { font-weight: 600; text-align: right; }
    </style>

    <div class="admin-layout">
        <div class="panel">
            <button onclick="document.getElementById('statsModal').style.display='flex'" class="btn btn-stats">
                Ver Estadísticas Generales
            </button>

            <div style="background: #f8fafc; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 1.5rem;">
                <h4 style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #475569; margin-bottom: 0.5rem;">Reporte Administrativo</h4>
                <form action="{{ route('reportes.store') }}" method="POST">
                    @csrf
                    <input type="text" id="direccion" name="direccion" placeholder="Dirección" class="input-clean" required>
                    <textarea name="descripcion" placeholder="Detalles..." class="input-clean" rows="2" required></textarea>
                    <input type="hidden" id="lat" name="latitud"><input type="hidden" id="lng" name="longitud">
                    <button type="submit" class="btn btn-save">Guardar</button>
                </form>
            </div>

            <h4 style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #94a3b8; margin-bottom: 1rem;">Pendientes ({{ $reportes->count() }})</h4>
            
            <div style="flex-grow: 1;">
                @foreach($reportes as $reporte)
                    <div class="card-report" onclick="verEnMapa({{ $reporte->latitud }}, {{ $reporte->longitud }}, '{{ $reporte->direccion }}')">
                        <div class="card-header">
                            <span class="badge-id">#{{ $reporte->id }}</span>
                            <span class="time">{{ $reporte->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="card-body">
                            <strong>{{ $reporte->direccion }}</strong><br>
                            {{ Str::limit($reporte->descripcion, 60) }}
                        </div>
                        <div class="card-footer">
                            <form action="{{ route('reportes.resolver', $reporte->id) }}" method="POST">
                                @csrf @method('PUT')
                                <button type="submit" onclick="event.stopPropagation()" class="btn-solve">Marcar Resuelto</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div style="margin-top: 1rem; border-top: 1px solid #e5e7eb; padding-top: 1rem;">
                <details>
                    <summary style="font-size: 0.8rem; cursor: pointer; color: #6b7280;">Registrar nuevo administrador</summary>
                    <form action="{{ route('admin.create') }}" method="POST" style="margin-top: 10px;">
                        @csrf
                        <input type="text" name="name" placeholder="Nombre" class="input-clean" required>
                        <input type="email" name="email" placeholder="Email" class="input-clean" required>
                        <input type="password" name="password" placeholder="Contraseña" class="input-clean" required>
                        <button class="btn" style="background: #4b5563; color: white;">Registrar</button>
                    </form>
                </details>
            </div>
        </div>

        <div class="map-area">
            <div id="map" style="width: 100%; height: 100%;"></div>
        </div>
    </div>

    <div id="statsModal" class="modal-overlay">
        <div class="modal-box">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                <h3 style="font-size:1.25rem; font-weight:700;">Resumen de Gestión</h3>
                <button onclick="document.getElementById('statsModal').style.display='none'" style="border:none; background:none; font-size:1.5rem; cursor:pointer;">&times;</button>
            </div>
            
            <div class="stat-grid">
                <div class="stat-item">
                    <div class="stat-val">{{ $stats['total_historico'] }}</div>
                    <div class="stat-label">Total Reportes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-val">{{ $stats['eficacia'] }}%</div>
                    <div class="stat-label">Eficacia</div>
                </div>
                <div class="stat-item">
                    <div class="stat-val" style="color: var(--danger);">{{ $stats['pendientes'] }}</div>
                    <div class="stat-label">Activos</div>
                </div>
            </div>

            <table class="table-clean">
                <tr><td>Reportes esta semana</td><td>{{ $stats['semana'] }}</td></tr>
                <tr><td>Reportes este mes</td><td>{{ $stats['mes'] }}</td></tr>
                <tr><td>Reportes este año</td><td>{{ $stats['anio'] }}</td></tr>
            </table>

            <div style="margin-top:2rem; text-align:right;">
                <button onclick="document.getElementById('statsModal').style.display='none'" style="color:#6b7280; background:none; border:none; cursor:pointer; font-weight:600;">Cerrar Ventana</button>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>

    var map = L.map('map', { zoomControl: false }).setView([25.54, -103.40], 13);
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '© OpenStreetMap, © CartoDB'
    }).addTo(map);


    var reportes = @json($reportes);
    
    var redIcon = L.divIcon({
        className: 'custom-div-icon',
        html: "<div style='background-color:#ef4444; width:12px; height:12px; border-radius:50%; border:2px solid white; box-shadow:0 0 4px rgba(0,0,0,0.3);'></div>",
        iconSize: [12, 12],
        iconAnchor: [6, 6]
    });

    reportes.forEach(r => {
        L.marker([r.latitud, r.longitud], {icon: redIcon}).addTo(map)
            .bindPopup(`<div style='font-family:sans-serif; font-size:12px;'><strong>${r.direccion}</strong><br>${r.descripcion}</div>`);
    });

    var markerDraft;

    var geocoder = L.Control.Geocoder.nominatim({
        geocodingQueryParams: { countrycodes: 'mx' }
    });

    L.Control.geocoder({
        geocoder: geocoder,
        defaultMarkGeocode: false,
        placeholder: "Buscar...",
        errorMessage: "x"
    })
    .on('markgeocode', function(e) {
        updateLocation(e.geocode.center, e.geocode.name);
        map.setView(e.geocode.center, 18);
    })
    .addTo(map);

    map.on('click', function(e) {

        var lat = e.latlng.lat.toFixed(5);
        var lng = e.latlng.lng.toFixed(5);
        var gpsText = `GPS: ${lat}, ${lng}`;
        

        updateLocation(e.latlng, gpsText);


        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${e.latlng.lat}&lon=${e.latlng.lng}`)
            .then(response => {
                if (!response.ok) throw new Error("Error de red");
                return response.json();
            })
            .then(data => {

                if (data.display_name) {
                    document.getElementById('direccion').value = data.display_name;
                }
            })
            .catch(error => {

                console.log("No se pudo obtener nombre de calle, usando GPS.");
            });
    });


    function updateLocation(latlng, text) {
        if(markerDraft) map.removeLayer(markerDraft);
        
        var blueIcon = L.divIcon({
            className: 'custom-div-icon',
            html: "<div style='background-color:#2563eb; width:16px; height:16px; border-radius:50%; border:2px solid white; box-shadow:0 0 5px rgba(37,99,235,0.5);'></div>",
            iconSize: [16, 16],
            iconAnchor: [8, 8]
        });
        
        markerDraft = L.marker(latlng, {icon: blueIcon}).addTo(map);
        
        document.getElementById('lat').value = latlng.lat;
        document.getElementById('lng').value = latlng.lng;
        
        if(text) document.getElementById('direccion').value = text;
    }
</script>
</x-app-layout>