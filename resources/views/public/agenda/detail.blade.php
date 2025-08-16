@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<style>
    .agenda-detail-card {
        max-width: 800px;
        margin: 50px auto;
        background-color: #ffffff;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0, 123, 255, 0.15);
        padding: 30px 35px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #0d3b99; /* biru gelap */
    }

    .agenda-header {
        margin-bottom: 15px;
    }

    .agenda-title {
        font-size: 1.9rem;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .agenda-meta {
        color: #3a5fcd;
        font-style: italic;
        font-size: 1rem;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .agenda-description {
        font-size: 1.15rem;
        line-height: 1.6;
        text-align: justify;
        color: #1a237e;
    }

    .btn-back {
        max-width: 800px;
        margin: 0 auto 30px;
        display: block;
        color: #0d3b99;
        font-weight: 600;
        text-decoration: none;
        border: 2px solid #0d3b99;
        padding: 8px 20px;
        border-radius: 10px;
        text-align: center;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .btn-back:hover {
        background-color: #2e5a87;
        color: #fff;
        text-decoration: none;
    }

    .btn-back i {
        margin-right: 6px;
    }
</style>

<div class="container mt-5">
    <a href="{{ route('public.agenda.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Agenda
    </a>

    <div class="agenda-detail-card">
        <div class="agenda-header">
            <h1 class="agenda-title">{{ $agenda->judul }}</h1>
            <p class="agenda-meta">
                <i class="fas fa-calendar-alt"></i>
                {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('l, d F Y') }}
            </p>
        </div>

        <div class="agenda-description">
            {{ $agenda->deskripsi }}
        </div>
    </div>
</div>
@endsection