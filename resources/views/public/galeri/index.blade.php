@extends('layouts.layout')

@section('title', 'Galeri')

@include('partials.accessibility')

@section('content')
<div class="container py-4 pt-5 pt-md-4 mt-8">
    <h2 class="text-center mb-4 text-2xl font-bold text-blue-800">📸 Galeri</h2>
    
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @forelse($galeris as $galeri)
            <div class="col galeri-col-mobile">
                <a href="{{ url('galeri/' . $galeri->id) }}" class="text-decoration-none w-100">
                    <div class="card h-100 shadow-sm galeri-card-mobile mx-auto">
                        <img src="{{ asset('storage/' . $galeri->foto_sampul) }}" 
                             class="card-img-top" 
                             alt="{{ htmlspecialchars($galeri->deskripsi, ENT_QUOTES, 'UTF-8') }}" 
                             style="height: 100px; object-fit: cover;">
                        <div class="card-body p-2">
                            <p class="card-text text-truncate">
                                {{ $galeri->deskripsi }}
                            </p>
                        </div>
                        <div class="card-footer text-muted text-center">
                            <small>
                                Dipublikasikan pada {{ $galeri->created_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted" style="font-size: 1rem;">Tidak ada galeri yang tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $galeris->links() }}
    </div>
</div>
@endsection

<style>
    .card-img-top {
        object-fit: cover;
        max-height: 100px;
    }

    .card-body {
        padding: 8px;
    }

    .card-text {
        font-size: 0.8rem;
        line-height: 1.1em;
        max-height: 5.5em;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 5;
        -webkit-box-orient: vertical;
    }

    .card-footer {
        font-size: 0.7rem;
        padding: 5px 8px;
    }

    a {
        text-decoration: none;
    }

    @media (max-width: 768px) {
        .galeri-col-mobile {
            display: flex;
            justify-content: center;
        }

        .galeri-card-mobile {
            width: 90%;
            max-width: 340px;
        }

        .card-img-top {
            max-height: 80px;
        }

        .card-text {
            font-size: 0.75rem;
            max-height: 4.4em;
            -webkit-line-clamp: 4;
        }
    }
</style>
