@extends('layouts.layout')

@section('title', 'Visi & Misi')

@section('content')

@include('partials.accessibility')

<style>
    .visimisi-container {
        padding: 2rem 1rem;
    }

    .visimisi-image img {
        max-width: 900px;
        margin: 0 auto 2rem auto;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        width: 100%;
        height: auto;
        transition: transform 0.6s ease;
        animation: zoomIn 1s ease;
        display: block;
    }

    @keyframes zoomIn {
        from {
            transform: scale(0.95);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .judul-card {
        max-width: 900px;
        margin: 0 auto -1rem auto;
        border-radius: 12px 12px 0 0;
        background-color: #2e5a87;
        color: white;
        padding: 1rem 1.5rem;
        z-index: 2;
        position: relative;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        text-align: center;
        animation: fadeUp 1s ease forwards;
    }

    .deskripsi-card {
        max-width: 900px;
        margin: 1rem auto 2rem auto;
        border-radius: 0 0 12px 12px;
        background-color: white;
        color: #333;
        padding: 1.5rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        animation: fadeUp 1.2s ease forwards;
        opacity: 0;
    }

    .deskripsi-card p {
        text-align: justify;
        line-height: 1.6;
        margin: 0;
    }

    @keyframes fadeUp {
        0% {
            transform: translateY(30px);
            opacity: 0;
        }
        100% {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @media (max-width: 768px) {
        .judul-card h2 {
            font-size: 1.3rem;
        }

        .deskripsi-card {
            padding: 1rem;
        }
    }

    @media (max-width: 480px) {
        .judul-card h2 {
            font-size: 1.1rem;
        }
    }
</style>

<div class="container-fluid visimisi-container">
    @forelse($visimisi as $item)
        {{-- Foto --}}
        @if($item->foto_visimisi)
            <div class="visimisi-image text-center">
                <img src="{{ asset('storage/' . $item->foto_visimisi) }}" alt="Foto Visi & Misi" class="img-fluid">
            </div>
        @endif

        {{-- Judul 1 --}}
        <div class="judul-card">
            <h2>{{ $item->judul_1 }}</h2>
        </div>

        {{-- Deskripsi 1 --}}
        <div class="deskripsi-card">
            <p>{!! nl2br(e($item->deskripsi_1)) !!}</p>
        </div>

        {{-- Judul 2 --}}
        <div class="judul-card">
            <h2>{{ $item->judul_2 }}</h2>
        </div>

        {{-- Deskripsi 2 --}}
        <div class="deskripsi-card">
            <p>{!! nl2br(e($item->deskripsi_2)) !!}</p>
        </div>
    @empty
        <div class="text-center my-5">
            <p class="text-muted">Belum ada data Visi & Misi yang tersedia.</p>
        </div>
    @endforelse
</div>

@endsection
