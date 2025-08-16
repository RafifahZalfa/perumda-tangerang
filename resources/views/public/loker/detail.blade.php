@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<style>
    body {
        background: #f0f2f5;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .loker-container {
        max-width: 1000px;
        margin: 60px auto;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        padding: 40px;
    }

    .loker-title {
        font-size: 1.8rem;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 30px;
        border-bottom: 3px solid #3498db;
        padding-bottom: 10px;
        text-align: center;
    }

    .loker-content {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
    }

    .loker-left,
    .loker-right {
        flex: 1 1 45%;
        min-width: 280px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .loker-section {
        background: #f9fbfc;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: inset 0 0 5px rgba(0,0,0,0.02);
    }

    .loker-section strong {
        display: block;
        font-weight: 600;
        color: #2980b9;
        margin-bottom: 6px;
        font-size: 0.95rem;
        text-transform: uppercase;
    }

    .loker-text {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #333;
        white-space: pre-line;
    }

    .btn-wrapper {
        width: 100%;
        text-align: center;
        margin-top: 20px;
    }

    .btn-back {
        display: inline-block;
        padding: 12px 24px;
        background-color: #3498db;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        border-radius: 8px;
        transition: background-color 0.3s ease;
    }

    .btn-back:hover {
        background-color: #2980b9;
    }

    /* Mobile only */
    @media (max-width: 768px) {
        .loker-container {
            padding: 20px;
        }

        .loker-title {
            font-size: 1.5rem;
        }

        .loker-content {
            flex-direction: column;
            gap: 20px;
        }

        .loker-left,
        .loker-right {
            flex: 1 1 100%;
            min-width: 100%;
        }

        .btn-back {
            width: 100%;
            font-size: 1rem;
        }
    }
</style>

<div class="loker-container">
    <div class="loker-title">{{ $loker->nama }}</div>

    <div class="loker-content">
        <div class="loker-left">
            <div class="loker-section">
                <strong>Tanggal</strong>
                <p class="loker-text">📅 {{ \Carbon\Carbon::parse($loker->tanggal)->translatedFormat('d F Y') }}</p>
            </div>
            <div class="loker-section">
                <strong>Syarat</strong>
                <p class="loker-text">{{ $loker->syarat }}</p>
            </div>
        </div>

        <div class="loker-right">
            <div class="loker-section">
                <strong>Deskripsi</strong>
                <p class="loker-text">{{ $loker->deskripsi }}</p>
            </div>
            <div class="loker-section">
                <strong>Cara Melamar</strong>
                <p class="loker-text">{{ $loker->cara_melamar }}</p>
            </div>
        </div>
    </div>

    <div class="btn-wrapper">
        <a href="{{ route('public.loker.index') }}" class="btn-back">&laquo; Kembali ke Daftar Lowongan</a>
    </div>
</div>
@endsection
