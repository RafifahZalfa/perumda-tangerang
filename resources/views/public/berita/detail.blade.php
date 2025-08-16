@extends('layouts.layout')

@section('title', $berita->title)

@include('partials.accessibility')

@section('content')
<section class="detail-berita container py-5">
    <!-- Title -->
    <h1 class="judul-detail-berita mb-4">{{ $berita->title }}</h1>

    <!-- Image (centered wrapper div) -->
    <div class="mb-4 text-center">
        <img src="{{ asset('storage/' . $berita->image) }}" 
             alt="{{ $berita->title }}" 
             class="img-fluid rounded shadow-lg hover-effect detail-image mx-auto d-block">
    </div>

    <!-- Author and Date -->
    <div class="text-center text-muted mb-3">
        <span>Dipublikasikan pada {{ $berita->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
    </div>

    <!-- Content -->
    <div class="mx-auto" style="max-width: 900px;">
        <div class="content-box p-4 shadow-lg rounded bg-light">
            <p class="text-justify">{!! nl2br(e($berita->content)) !!}</p>
        </div>
    </div>

    <!-- Back Button -->
    <div class="text-center mt-4">
        <a href="{{ route('public.berita.index') }}" class="btn btn-primary btn-md btn-back">Kembali ke Berita Lain</a>
    </div>
</section>
@endsection

@section('styles')
<style>
    .judul-detail-berita {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2e5a87;
        line-height: 1.4;
        text-align: justify;
    }

    .detail-image {
        max-width: 90%;
        height: auto;
        transition: transform 0.3s ease;
    }

    .hover-effect:hover {
        transform: scale(1.05);
    }

    .content-box {
        background-color: #ffffff;
        border-left: 5px solid #007bff;
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-md {
        padding: 12px 24px;
        font-size: 1.1rem;
        border-radius: 25px;
        transition: background-color 0.3s ease;
    }

    .btn-back:hover {
        background-color: #0056b3;
        transform: scale(1.05);
    }

    @media (max-width: 768px) {
        .judul-detail-berita {
            font-size: 1.4rem;
        }

        .btn-md {
            font-size: 1rem;
        }

        .content-box {
            padding: 1rem;
        }

        .detail-image {
            max-width: 100%;
        }
    }
</style>
@endsection
