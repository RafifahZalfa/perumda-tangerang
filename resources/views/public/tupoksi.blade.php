@extends('layouts.layout')

@section('title', 'Tugas Pokok dan Fungsi')

@include('partials.accessibility')

@section('content')
<style>
    .tupoksi-wrapper {
        padding: 2rem 1rem;
    }

    .tupoksi-row {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 2rem;
        max-width: 1100px;
        margin: 0 auto;
    }

    .tupoksi-card {
        flex: 1 1 48%;
        background-color: #ffffff;
        border-radius: 15px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
        padding: 2rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .tupoksi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 20px rgba(0, 0, 0, 0.12);
    }

    .tupoksi-card h2 {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 1rem;
        color: #2e5a87;
    }

    .tupoksi-card p {
        text-align: justify;
        color: #333;
        line-height: 1.6;
    }

    .tupoksi-image {
        max-width: 900px;
        margin: 0 auto 2rem auto;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        animation: floatImage 3s ease-in-out infinite;
    }

    .tupoksi-image img {
        width: 100%;
        height: auto;
        border-radius: 15px;
    }

    @keyframes floatImage {
        0% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-10px);
        }
        100% {
            transform: translateY(0px);
        }
    }

    @media (max-width: 768px) {
        .tupoksi-row {
            flex-direction: column;
        }

        .tupoksi-card {
            flex: 1 1 100%;
        }
    }
</style>

<div class="container-fluid tupoksi-wrapper">
    @forelse($tupoksis as $item)
        <!-- Foto -->
        @if($item->foto_tupoksi)
            <div class="tupoksi-image">
                <img src="{{ asset('storage/' . $item->foto_tupoksi) }}" alt="Foto Tupoksi">
            </div>
        @endif

        <!-- Card Kanan-Kiri -->
        <div class="tupoksi-row">
            <div class="tupoksi-card">
                <h2>{{ $item->judul_1 }}</h2>
                <p>{!! nl2br(e($item->deskripsi_1)) !!}</p>
            </div>

            <div class="tupoksi-card">
                <h2>{{ $item->judul_2 }}</h2>
                <p>{!! nl2br(e($item->deskripsi_2)) !!}</p>
            </div>
        </div>
    @empty
        <div class="text-center my-5">
            <p class="text-muted">Belum ada data Tugas Pokok dan Fungsi yang tersedia.</p>
        </div>
    @endforelse
</div>
@endsection
