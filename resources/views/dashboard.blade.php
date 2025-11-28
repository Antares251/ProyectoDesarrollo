<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reporte de Incidencias
        </h2>
    </x-slot>

    <style>
        /* Variables de Diseño */
        :root {
            --primary: #2563eb; /* Azul Profesional */
            --bg-light: #f9fafb;
            --border: #e5e7eb;
            --text-main: #111827;
            --text-sub: #6b7280;
        }

        /* Layout Principal */
        .app-container {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 65px); /* Resta el header */
            background-color: var(--bg-light);
        }

        /* Barra Lateral (Formulario) */
        .sidebar {
            width: 100%;
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            z-index: 10;
        }

        /* Mapa */
        .map-container {
            flex-grow: 1;
            position: relative;
            z-index: 0;
        }

        /* Media Query: Escritorio (Pantallas grandes) */
        @media (min-width: 768px) {
            .app-container { flex-direction: row; }
            .sidebar { 
                width: 380px; 
                min-width: 380px; 
                border-right: 1px solid var(--border); 
                border-bottom: none;
                height: 100%;
            }
        }

        /* Componentes */
        h3 { font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.5rem; letter-spacing: -0.025em; }
        p.subtitle { font-size: 0.85rem; color: var(--text-sub); margin-bottom: 1.5rem; line-height: 1.4; }
        
        label { display: block; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: var(--text-sub); margin-bottom: 0.4rem; letter-spacing: 0.05em; }
        
        input[type="text"], textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 0.6rem;
            font-size: 0.9rem;
            color: var(--text-main);
            transition: all 0.2s;
            background: #fff;
        }
        input:focus, textarea:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .gps-box {
            background-color: #f3f4f6;
            padding: 0.8rem;
            border-radius: 6px;
            margin-top: 0.5rem;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            padding: 0.8rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-top: 1rem;
            transition: background 0.2s;
            text-align: center;
        }
        .btn-primary:hover { background-color: #1d4ed8; }

        .alert-success {
            background-color: #ecfdf5; color: #065f46; 
            padding: 0.75rem; text-align: center; font-size: 0.9rem; font-weight: 600;
            border-bottom: 1px solid #a7f3d0;
        }

        /* Mapa limpio */
        #map { width: 100%; height: 100%; }
    </style>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="app-container">
        <div class="sidebar">
            <h3>Nuevo Reporte</h3>
            <p class="subtitle">Complete los datos a continuación. Use el mapa para mayor precisión.</p>

            <form action="{{ route('reportes.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                @csrf

                <div>
                    <label>Dirección</label>
                    <input type="text" id="direccion" name="direccion" placeholder="Buscar calle..." required>
                </div>

                <div>
                    <label>Detalles del Problema</label>
                    <textarea name="descripcion" rows="4" placeholder="Describa la fuga..." required></textarea>
                </div>

                <div class="gps-box">
                    <label style="margin-bottom: 0.5rem;">Coordenadas GPS</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                        <input type="text" id="lat" name="latitud" placeholder="Latitud" readonly style="background: #e5e7eb; cursor: not-allowed;">
                        <input type="text" id="lng" name="longitud" placeholder="Longitud" readonly style="background: #e5e7eb; cursor: not-allowed;">
                    </div>
                </div>

                <button type="submit" class="btn-primary">Registrar Reporte</button>
            </form>
        </div>

        <div class="map-container">
            <div id="map"></div>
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