@extends('layouts.layout')

@section('title', 'Selayang Pandang')

@section('content')
@include('partials.accessibility')

<!-- Optional CDN jika layout belum ada -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">

<div class="container my-5 selayang-container">
    @forelse($selayang_pandang as $item)
        <!-- Foto -->
        @if($item->foto_selayang)
            <div class="image-wrapper mb-4">
                <img src="{{ asset('storage/' . $item->foto_selayang) }}" alt="Foto Selayang Pandang" class="selayang-image">
            </div>
        @endif

        <!-- Card Judul 1 + Deskripsi 1 -->
        @if($item->judul_1 || $item->deskripsi_1)
            <div class="selayang-card">
                @if($item->judul_1)
                    <h2 class="selayang-title"><i class="bi bi-info-circle"></i> {{ $item->judul_1 }}</h2>
                @endif
                @if($item->deskripsi_1)
                    <p class="selayang-desc">{!! nl2br(e($item->deskripsi_1)) !!}</p>
                @endif
            </div>
        @endif

        <!-- Card Judul 2 + Deskripsi 2 -->
        @if($item->judul_2 || $item->deskripsi_2)
            <div class="selayang-card">
                @if($item->judul_2)
                    <h2 class="selayang-title"><i class="bi bi-journal-richtext"></i> {{ $item->judul_2 }}</h2>
                @endif
                @if($item->deskripsi_2)
                    <p class="selayang-desc">{!! nl2br(e($item->deskripsi_2)) !!}</p>
                @endif
            </div>
        @endif
    @empty
        <div class="empty-state">Belum ada data Selayang Pandang yang tersedia.</div>
    @endforelse
</div>
@endsection

@section('styles')
<style>
    *, *::before, *::after {
        box-sizing: border-box;
    }

    .selayang-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #222;
    }

    .image-wrapper {
        width: 100%;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .selayang-image {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .image-wrapper:hover .selayang-image {
        transform: scale(1.03);
    }

    .selayang-card {
        background: #fdfdfd;
        border-radius: 14px;
        padding: 24px 22px;
        margin-bottom: 28px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        transition: box-shadow 0.3s ease;
    }

    .selayang-card:hover {
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
    }

    .selayang-title {
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: 12px;
        color: #0d3b99;
    }

    .selayang-desc {
        font-size: 1rem;
        line-height: 1.6;
        color: #444;
        text-align: justify !important;
        white-space: pre-line;
    }

    .empty-state {
        text-align: center;
        font-style: italic;
        color: #888;
        font-size: 1.1rem;
        margin-top: 50px;
    }

    @media (max-width: 768px) {
        .selayang-container {
            padding: 0 15px;
        }

        .selayang-title {
            font-size: 1.4rem;
        }

        .selayang-desc {
            font-size: 0.95rem;
        }
    }
</style>
@endsection
