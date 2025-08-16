@extends('layouts.layout')

@section('title', 'Detail Galeri - ' . $galeri->deskripsi)

@include('partials.accessibility')

@section('head')
    <!-- Fancybox 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />
    <style>
        h2.detail-galeri-title {
            font-size: 2rem;
            font-weight: bold;
            color: #2e5a87 !important;
        }
        .img-thumbnail {
            border-radius: 0.5rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
@endsection

@section('content')
<div class="container py-4 pt-5 pt-md-4 mt-8">
    <h2 class="text-center mb-4 detail-galeri-title">
        📸 {{ $galeri->deskripsi }}
    </h2>

    <div class="row g-3 justify-content-center">
        {{-- Foto Sampul --}}
        <div class="col-6 col-md-4 col-lg-3">
            <a data-fancybox="galeri" data-caption="Foto Sampul"
               href="{{ asset('storage/' . $galeri->foto_sampul) }}">
                <img src="{{ asset('storage/' . $galeri->foto_sampul) }}" 
                     alt="Foto Sampul Galeri" 
                     class="img-thumbnail" 
                     style="height: 180px; width: 100%; object-fit: cover;">
            </a>
        </div>

        {{-- Foto Album --}}
        @foreach($galeri->album_photos as $foto)
            <div class="col-6 col-md-4 col-lg-3">
                <a data-fancybox="galeri" data-caption="Foto Album"
                   href="{{ asset('storage/' . $foto->foto) }}">
                    <img src="{{ asset('storage/' . $foto->foto) }}" 
                         alt="Foto Album" 
                         class="img-thumbnail" 
                         style="height: 180px; width: 100%; object-fit: cover;">
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
    <!-- Fancybox 4 JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
    <script>
        // Optional: Fancybox init config
        Fancybox.bind("[data-fancybox='galeri']", {
            Thumbs: {
                autoStart: true
            },
            Toolbar: {
                display: ["close"],
            },
            Images: {
                zoom: true,
            },
            Carousel: {
                infinite: true
            }
        });
    </script>
@endsection
