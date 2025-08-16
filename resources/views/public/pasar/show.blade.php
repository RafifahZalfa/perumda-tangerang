@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<!-- CSS Eksternal -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />

<!-- Kontainer Utama -->
<div class="container" style="padding-top: 10px; padding-bottom: 20px;">
    {{-- Foto Pasar --}}
    @if($pasar && $pasar->foto_pasar)
        <div class="rounded overflow-hidden shadow-lg mx-auto mb-3" style="max-width: 1000px;">
            <img src="{{ asset('storage/' . $pasar->foto_pasar) }}" alt="{{ $pasar->nama_pasar }}" class="img-fluid w-100" style="height: 400px; object-fit: cover;">
        </div>
    @endif

    {{-- Detail Pasar --}}
    <div class="card shadow rounded-4 mx-auto mb-4" style="max-width: 1000px;">
        <div class="card-body px-4 py-4">
            @if($pasar)
                <h2 class="mb-4 fw-bold text-center">{{ $pasar->nama_pasar }}</h2>
                <div class="row g-3 text-muted">
                    <!-- semua data pasar -->
                    <div class="col-md-12">
                        <i class="bi bi-geo-alt-fill me-2"></i><strong>Lokasi:</strong> {{ $pasar->lokasi }}
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-shop me-2"></i><strong>Jumlah Lapak:</strong> {{ $pasar->kapasitas }}
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-aspect-ratio me-2"></i><strong>Luas Lahan:</strong> {{ $pasar->luas_lahan }} m²
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-building me-2"></i><strong>Luas Bangunan:</strong> {{ $pasar->luas_bangunan }} m²
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-toggle-on me-2"></i><strong>Status:</strong> {{ $pasar->status }}
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-person-badge me-2"></i><strong>Pemilik:</strong> {{ $pasar->pemilik }}
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-person-gear me-2"></i><strong>Dikelola oleh:</strong> {{ $pasar->dikelola }}
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-shop-window me-2"></i><strong>Jumlah Kios:</strong> {{ $pasar->jumlah_kios }}
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-grid-3x3-gap-fill me-2"></i><strong>Jumlah Los:</strong> {{ $pasar->jumlah_los }}
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-boxes me-2"></i><strong>Total Ruang Dagang:</strong> {{ $pasar->total_ruang_dagang }}
                    </div>
                    <div class="col-md-6">
                        <i class="bi bi-people-fill me-2"></i><strong>Jumlah PKL Luar:</strong> {{ $pasar->jumlah_pkl_luar }}
                    </div>
                </div>
                <div class="mt-4" style="text-align: justify; line-height: 1.8; font-size: 1.05rem;">
                    {{ $pasar->deskripsi }}
                </div>
            @else
                <p class="text-center text-muted">Data pasar tidak tersedia.</p>
            @endif
        </div>
    </div>

    {{-- Peta Lokasi --}}
    <div class="card shadow rounded-4 mx-auto mb-0" style="max-width: 1000px;">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-map me-2"></i>Lokasi di Peta</h5>
            <div id="map-container">
                <div id="map"></div>
            </div>
        </div>
    </div>
</div>

<!-- JS Leaflet -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const lat = {{ $pasar->latitude ?? -6.178306 }};
        const lng = {{ $pasar->longitude ?? 106.631889 }};

        const map = L.map('map').setView([lat, lng], 15);

        const street = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        });

        const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri'
        });

        street.addTo(map);
        L.control.layers({ "Jalan": street, "Satelit": satellite }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup("<strong>{{ $pasar->nama_pasar }}</strong><br>{{ $pasar->lokasi }}")
            .openPopup();

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(pos) {
                const userLat = pos.coords.latitude;
                const userLng = pos.coords.longitude;

                L.Routing.control({
                    waypoints: [
                        L.latLng(userLat, userLng),
                        L.latLng(lat, lng)
                    ],
                    routeWhileDragging: false,
                    draggableWaypoints: false,
                    addWaypoints: false,
                    lineOptions: {
                        styles: [{ color: 'blue', weight: 4 }]
                    },
                    createMarker: () => null
                }).addTo(map);
            }, function(err) {
                console.warn('Lokasi tidak tersedia: ', err.message);
            });
        }
    });
</script>

<!-- CSS khusus untuk peta -->
<style>
#map-container {
    position: relative;
    height: 300px;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #ddd;
    box-shadow: 0 4px 8px rgba(0, 0, 0, .1);
}

#map {
    height: 100%;
    width: 100%;
    position: relative;
    z-index: 100;
}

.leaflet-control-zoom {
    position: absolute !important;
    top: 20px !important;
    left: 20px !important;
    z-index: 500 !important;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
}
</style>
@endsection
