<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard Perumda Pasar Kota Tangerang')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @yield('head')

    @vite(['resources/css/app.css','resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">
    <link rel="stylesheet" href="{{ asset('css/berita.css') }}">
    <link rel="stylesheet" href="{{ asset('css/topoksi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengawas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/selayang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/struktur.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kegiatan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/akomodasi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/direksi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/banner.css') }}">

    {{-- Flex Layout CSS to Push Footer to Bottom --}}
    <style>
        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }
    </style>

    {{-- Optional CSS for Popup Belanja --}}
    @if (request()->routeIs('public.dashboard'))
        <style>
            .popup-belanja-overlay {
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 9999;
                animation: fadeIn 0.6s ease-in-out;
            }

            .popup-belanja-box {
                background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
                border-left: 8px solid #00bcd4;
                padding: 20px 25px 25px;
                border-radius: 20px;
                text-align: left;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
                width: 320px;
                max-width: 90vw;
                position: relative;
                font-family: 'Segoe UI', sans-serif;
                transition: all 0.3s ease;
            }

            .popup-belanja-box:hover {
                transform: scale(1.02);
            }

            .popup-belanja-close {
                position: absolute;
                top: 10px;
                right: 12px;
                font-size: 22px;
                background: transparent;
                border: none;
                color: #444;
                cursor: pointer;
            }

            .popup-belanja-box h5 {
                margin-bottom: 10px;
                font-size: 1.25rem;
                font-weight: 600;
                color: #007b8a;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .popup-belanja-box h5 i {
                color: #0097a7;
                font-size: 1.2rem;
            }

            .popup-belanja-box p {
                font-size: 0.95rem;
                color: #444;
                margin-bottom: 12px;
            }

            .popup-belanja-box .btn-success {
                background-color: #009688;
                border: none;
                padding: 8px 18px;
                font-size: 0.9rem;
                font-weight: 500;
                border-radius: 50px;
                transition: background-color 0.3s ease;
            }

            .popup-belanja-box .btn-success:hover {
                background-color: #00796b;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    @endif
</head>

<body>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    {{-- Header --}}
    @include('includes.header')

    {{-- Popup Belanja --}}
    @if (request()->routeIs('public.dashboard'))
    <div id="popupBelanjaOverlay" class="popup-belanja-overlay">
        <div class="popup-belanja-box">
            <button id="popupCloseBtn" class="popup-belanja-close" aria-label="Tutup">&times;</button>
            <h5><i class="fas fa-shopping-basket"></i> Belanja Online Yuk!</h5>
            <p>Kunjungi pasar online <b>Perumda Pasar Kota Tangerang</b> dan temukan produk terbaik!</p>
            <a href="{{ route('public.products.index') }}" class="btn btn-success rounded-pill">Belanja Sekarang</a>
        </div>
    </div>
    @endif

    {{-- Banner --}}
    @yield('banner')

    {{-- Konten --}}
    <main>
        <div class="content">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    @include('includes.footer')

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/javascript.js') }}"></script>

    {{-- Notifikasi --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- JS Popup Belanja --}}
    @if (request()->routeIs('public.dashboard'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const popup = document.getElementById('popupBelanjaOverlay');
            const closeBtn = document.getElementById('popupCloseBtn');

            popup.style.display = 'block';

            closeBtn.addEventListener('click', function () {
                popup.style.display = 'none';
            });
        });
    </script>

    {{-- Leaflet Peta --}}
    <script>
        const map = L.map('map').setView([-6.1765, 106.6305], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const pasarLocations = [
            { name: "Pasar Anyar", coords: [-6.1756285, 106.6350645], id: 1 },
            { name: "Pasar Bandeng", coords: [-6.2001925, 106.6146349], id: 20 },
            { name: "Pasar Cibodas", coords: [-6.1868761, 106.5986768], id: 30 },
            { name: "Pasar Gerendeng", coords: [-6.1722844, 106.6268254], id: 3 },
            { name: "Pasar Grand Duta", coords: [-6.1728243, 106.5858130], id: 5 },
            { name: "Pasar Jatake", coords: [-6.2011115, 106.5732484], id: 4 },
            { name: "Pasar Laris Cibodas", coords: [-6.1862799, 106.5981417], id: 7 },
            { name: "Pasar Malabar", coords: [-6.2096842, 106.6104725], id: 8 },
            { name: "Pasar Poris Indah", coords: [-6.1748160, 106.6851940], id: 9 },
            { name: "Pasar Ramadhani", coords: [-6.1683667, 106.6184221], id: 2 },
        ];

        pasarLocations.forEach(pasar => {
            L.marker(pasar.coords, { title: pasar.name }).addTo(map)
                .bindPopup(`<b>${pasar.name}</b>`)
                .on('click', () => {
                    window.location.href = `/pasar/${pasar.id}`;
                });
        });
    </script>
    @endif

    {{-- Stack Scripts --}}
    @stack('scripts')
</body>
</html>
