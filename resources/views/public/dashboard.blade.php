@extends('layouts.layout')
@section('title', 'Dashboard Perumda Pasar Kota Tangerang')
@include('partials.accessibility')

@section('banner')
<!-- BANNER FULL -->
<section class="banner">
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">

            <!-- Video Slide -->
            <div class="carousel-item active position-relative">
                <video id="bannerVideo" autoplay muted loop playsinline class="banner-media">
                    <source src="{{ asset('uploads/videos/videoo.mp4') }}" type="video/mp4" />
                    Browser tidak mendukung video tag.
                </video>
                <div class="banner-text text-center position-absolute top-50 start-50 translate-middle text-white">
                    <h2 class="fw-bold display-4">PERUMDA PASAR KOTA TANGERANG</h2>
                    <p class="small mt-2">(Klik video untuk mute/unmute)</p>
                </div>
            </div>

            <!-- Foto Banner 1 -->
            <div class="carousel-item position-relative">
                <a href="{{ route('public.selayang_pandang') }}">
                    <img src="{{ asset('uploads/images/banner1.jpg') }}" alt="Banner 1" class="banner-media">
                    <div class="banner-text text-center position-absolute top-50 start-50 translate-middle text-white">
                        <h2 class="fw-bold display-4">PERUMDA PASAR KOTA TANGERANG</h2>
                    </div>
                </a>
            </div>

            <!-- Foto Banner 2 -->
            <div class="carousel-item position-relative">
                <a href="{{ route('public.products.index') }}">
                    <img src="{{ asset('uploads/images/pasar.png') }}" alt="Banner 2" class="banner-media">
                    <div class="banner-text text-center position-absolute top-50 start-50 translate-middle text-white">
                        <h2 class="fw-bold display-4">PERUMDA PASAR KOTA TANGERANG</h2>
                    </div>
                </a>
            </div>
        </div>

        <!-- Navigasi Carousel -->
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<style>
.banner {
    width: 100vw;
    height: 100vh;
    margin: 0;
    padding: 0;
    position: relative;
}
.banner-media {
    width: 100vw;
    height: 100vh;
    object-fit: cover;
}
.carousel-item,
.carousel-item > a {
    height: 100vh;
}
.banner-text {
    z-index: 2;
    text-shadow: 2px 2px 8px rgba(0,0,0,.7);
}
@media (max-width: 768px) {
    @media (max-width: 768px) {
    .banner,
    .banner-media,
    .carousel-item,
    .carousel-item > a {
        height: 60vh; /* batasi tinggi agar tidak terlalu panjang */
    }

    .banner-text h2 {
        font-size: 1.6rem;
    }

    .banner-text p {
        font-size: 0.9rem;
    }
    
@media (max-width: 768px) {
    .berita-scroll {
        display: flex;
        overflow-x: auto;
        flex-wrap: nowrap;
        gap: 16px;
        scroll-snap-type: x mandatory;
    }
    .berita-scroll > .col-12 {
        flex: 0 0 auto;
        scroll-snap-align: start;
        width: 80%;
        max-width: 300px;
    }
}

</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const video = document.getElementById('bannerVideo');
    const carouselEl = document.getElementById('bannerCarousel');
    const carousel = new bootstrap.Carousel(carouselEl, {
        interval: false,
        pause: false,
        ride: false
    });
    video.addEventListener('ended', function() {
        carousel.next();
    });
    video.addEventListener('click', function() {
        video.muted = !video.muted;
    });
});
</script>
@endsection

@section('content')
<!-- Berita Seksi -->
<section class="berita container my-2">
    <h2 class="text-center fw-bold mb-2">Berita Terkini</h2>
    <div class="row justify-content-center g-4 mt-2">
        @isset($beritas)
            @foreach ($beritas->take(6) as $berita)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card berita-card-equal shadow-sm rounded-4 h-100">
                        <div class="position-relative berita-img-equal">
                            <img src="{{ asset('storage/' . $berita->image) }}" alt="{{ $berita->title }}" class="card-img-top">
                            <span class="badge position-absolute top-0 end-0 m-2 bg-primary text-white p-2 rounded-3">
                                {{ $berita->created_at->format('d M Y') }}
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ \Illuminate\Support\Str::limit($berita->title, 60) }}</h5>
                            <a href="{{ route('public.berita.detail', ['id' => $berita->id]) }}" class="btn btn-outline-primary rounded-pill mt-3 w-100">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p class="text-center">Belum ada berita tersedia.</p>
        @endisset
    </div>
</section>

<style>
/* Hanya ubah di HP (<=576px) */
@media (max-width: 576px) {
    .berita .row {
        justify-content: center !important; /* Rata tengah di HP */
    }

    .berita .col-12 {
        display: flex;
        justify-content: center; /* Card ada di tengah */
    }

    .berita-card-equal {
        max-width: 320px; /* biar gak mepet kiri-kanan */
        width: 100%;
    }
}
</style>


<!-- Seksi Info Pangan -->
<section class="info-pangan container-fluid my-2">
    <h2 class="text-center fw-bold mb-2">Info Pangan</h2>
    <div class="scroll-wrapper">
        <div class="info-slider d-flex flex-nowrap">
            @if(isset($kategoris) && $kategoris->count() > 0)
                @foreach($kategoris as $kategori)
                    <div class="info-item text-center position-relative">
                        <a href="{{ route('public.pangan.detail', ['slug' => $kategori->slug]) }}" class="text-decoration-none">
                            <div class="info-icon">
                                <img src="{{ asset('storage/' . $kategori->foto_kategori) }}" alt="{{ $kategori->nama_kategori }}" />
                            </div>
                            <h3 class="text-dark mt-2" style="font-size: 14px;">
                                {{ $kategori->nama_kategori }}
                            </h3>
                        </a>
                    </div>
                @endforeach
            @else
                <p class="text-center">Belum ada kategori tersedia.</p>
            @endif
        </div>
    </div>
</section>

<style>
/* Default Desktop */
.scroll-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
}

.info-slider {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.info-item {
    margin: 0 12px;
}

.info-icon img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 50%;
}

/* Tampilan HP */
@media (max-width: 576px) {
    .scroll-wrapper {
        overflow-x: auto;                  /* aktifkan scroll horizontal */
        -webkit-overflow-scrolling: touch; /* smooth scroll di HP */
        justify-content: flex-start;       /* mulai dari awal */
    }

    .info-slider {
        flex-wrap: nowrap;                 /* jangan turun ke bawah */
        justify-content: flex-start;       /* item mulai dari kiri */
        width: max-content;                 /* supaya lebar sesuai konten */
        padding-left: 10px;                 /* beri jarak kiri */
    }

    .info-item {
        flex: 0 0 auto;                     /* tetap ukuran asli */
        width: 90px;                        /* lebar card */
        margin: 0 8px 0 0;                  /* jarak antar item */
    }

    .info-icon img {
        width: 70px;
        height: 70px;
    }

    .info-item h3 {
        font-size: 13px;
        margin-top: 6px;
    }
}
</style>


<!-- Seksi Lokasi Pasar -->
<section class="lokasi container pt-2 pb-4">
    <h2 class="text-center fw-bold mb-2" style="margin-top: -10px;">Lokasi Pasar</h2>
    <div id="map" style="height: 400px;" class="rounded"></div>
</section>

<!-- SCRIPT PETA TARUH DI SINI -->
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const map = L.map('map', {
        zoomControl: false
    }).setView([-6.178306, 106.631889], 13);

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

    pasarLocations.forEach((pasar) => {
        L.marker(pasar.coords)
            .addTo(map)
            .bindPopup(`<b>${pasar.name}</b>`)
            .on('click', () => {
                window.location.href = `/pasar/${pasar.id}`;
            });
    });

    const customZoom = L.control({ position: 'topleft' });
    customZoom.onAdd = function(map) {
        const div = L.DomUtil.create('div', 'leaflet-bar custom-zoom-control');
        div.innerHTML = `
            <a href="#" class="zoom-in" title="Zoom In"><i class="bi bi-plus-lg"></i></a>
            <a href="#" class="zoom-out" title="Zoom Out"><i class="bi bi-dash-lg"></i></a>
        `;
        return div;
    };
    customZoom.addTo(map);

    document.querySelector('.zoom-in').onclick = (e) => {
        e.preventDefault();
        map.zoomIn();
    };
    document.querySelector('.zoom-out').onclick = (e) => {
        e.preventDefault();
        map.zoomOut();
    };
});
</script>
@endpush

<style>
#map {
    height: 400px;
    border: 2px solid #ddd;
    box-shadow: 0 4px 8px rgba(0,0,0,.1);
    border-radius: 12px;
    position: relative;
    z-index: 1;
    overflow: hidden;
}

.custom-zoom-control a {
    display: block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    text-align: center;
    font-size: 1.2rem;
    color: #333;
    background: white;
    border-bottom: 1px solid #ccc;
    text-decoration: none;
    transition: background .3s, color .3s;
}
.custom-zoom-control a:last-child {
    border-bottom: none;
}
.custom-zoom-control a:hover {
    background: #0d6efd;
    color: white;
}

.berita-card-equal {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.berita-card-equal:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,.15);
}
.berita-img-equal img {
    height: 220px;
    object-fit: cover;
}
.scroll-wrapper {
    overflow-x: auto;
    scrollbar-width: none;
}
.scroll-wrapper::-webkit-scrollbar {
    display: none;
}
.info-slider {
    display: flex;
    padding-bottom: 20px;
}
.info-item {
    min-width: 200px;
    padding: 20px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,.1);
    transition: transform .3s ease, box-shadow .3s ease;
}
.info-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px rgba(0,0,0,.2);
}
.info-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto;
    position: relative;
    overflow: hidden;
    border-radius: 50%;
}
.info-icon img {
    width: 100%; 
    height: 100%; 
    object-fit: cover;
    transition: transform .3s ease;
}
.info-icon:hover img {
    transform: scale(1.1) rotate(10deg);
}
.icon-hover {
    position: absolute;
    top: 0;
    left: 0;
    width:100%; 
    height:100%; 
    border-radius:50%; 
    background: rgba(0,0,0,.2);
    opacity:0;
    transition: opacity .3s ease;
}
.info-icon:hover .icon-hover {
    opacity:1;
}
section h2 {
    margin-bottom: 1rem !important;
}
@media (max-width: 768px) {
    #map {
        height: 250px !important;
    }
}
</style>
@endsection