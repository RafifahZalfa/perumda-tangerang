@extends('layouts.layout')

@section('title', $berita->title)

@include('partials.accessibility')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <!-- Kolom 1: Berita Utama -->
        <div class="col-lg-8 mb-4">
            {{-- Judul --}}
            <h1 class="mb-3 berita-title justify-title">
                <i class="bi bi-newspaper"></i> {{ $berita->title }}
            </h1>

            {{-- Gambar --}}
            <div class="mb-4 text-center">
                <img src="{{ asset('storage/' . $berita->image) }}"
                     alt="{{ $berita->title }}"
                     class="rounded shadow-sm hover-effect berita-img">
            </div>

            {{-- Tanggal dan Waktu --}}
            <div class="text-muted mb-3">
                Dipublikasikan pada {{ $berita->created_at->translatedFormat('d F Y, H:i') }} WIB
            </div>

            {{-- Konten --}}
            <div class="content-box p-4 shadow rounded bg-light">
                <p style="text-align: justify;">{!! nl2br(e($berita->content)) !!}</p>
            </div>

            {{-- Tombol Kembali --}}
            <div class="mt-4">
                <a href="{{ route('public.berita.index') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left-circle"></i> Kembali ke Berita Lain
                </a>
            </div>
        </div>

        <!-- Kolom 2: Berita Populer -->
        <div class="col-lg-4 mb-4">
            <h5 class="mb-3 border-bottom pb-2 text-primary">
                <i class="bi bi-fire"></i> Berita Terpopuler
            </h5>
            @foreach($beritaPopuler as $item)
                <a href="{{ route('public.berita.show', $item->slug) }}" class="text-decoration-none text-dark">
                    <div class="d-flex gap-3 mb-4 border-bottom pb-3 align-items-start">
                        <img src="{{ asset('storage/' . $item->image) }}"
                             class="rounded"
                             style="width: 90px; height: 70px; object-fit: cover; flex-shrink: 0;"
                             alt="{{ $item->title }}">
                        <div>
                            <strong class="d-block text-primary">
                                {{ \Illuminate\Support\Str::limit($item->title, 60) }}
                            </strong>
                            <small class="text-muted">{{ $item->created_at->translatedFormat('d M Y') }}</small>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .berita-title {
        color: #2e5a87 !important;
        font-size: 2.2rem;
        font-weight: 700;
        line-height: 1.4;
    }

    .justify-title {
        text-align: justify;
    }

    .hover-effect {
        transition: transform 0.3s;
    }

    .hover-effect:hover {
        transform: scale(1.02);
    }

    .content-box {
        background-color: #fff;
        border-left: 4px solid #2e5a87;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .berita-img {
        max-width: 100%;
        max-height: 400px;
        height: auto;
        object-fit: cover;
        display: inline-block;
    }

    @media (max-width: 768px) {
        .berita-title {
            font-size: 1.5rem;
        }

        .berita-img {
            max-height: 300px;
        }
    }
</style>
@endsection
