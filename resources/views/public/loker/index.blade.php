@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<style>
    .hero-loker {
        background: url('{{ asset('uploads/images/lowongan.jpg') }}') center center / cover no-repeat;
        aspect-ratio: 16 / 5;
        width: 100%;
        max-width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        position: relative;
        text-align: center;
        padding: 0 20px;
        margin-top: 60px;
        margin-bottom: 40px;
        border-radius: 12px;
        overflow: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .hero-loker::after {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        border-radius: 12px;
    }

    .hero-loker-content {
        position: relative;
        z-index: 1;
        max-width: 700px;
    }

    .hero-loker h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.6);
    }

    .hero-loker p {
        font-size: 1.05rem;
        margin: 0;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
    }

    .loker-section {
        background-color: #f0f7ff;
        padding: 30px 20px 60px;
    }

    .loker-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
        max-width: 900px;
        margin: auto;
    }

    @media (min-width: 768px) {
        .loker-grid {
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        }
    }

    .loker-card {
        background: white;
        border-radius: 15px;
        padding: 24px 28px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border-left: 5px solid #1e90ff;
        cursor: pointer;
    }

    .loker-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 28px rgba(30, 144, 255, 0.3);
    }

    .loker-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a237e;
        margin-bottom: 10px;
    }

    .loker-meta {
        font-size: 0.9rem;
        color: #455a64;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .loker-meta i {
        color: #1e90ff;
        font-size: 1.1rem;
    }

    .loker-snippet {
        font-size: 1rem;
        color: #37474f;
        margin: 14px 0 20px 0;
        line-height: 1.4;
        min-height: 54px;
    }

    .btn-detail {
        background-color: #1e90ff;
        color: #fff;
        font-weight: 600;
        padding: 9px 18px;
        border-radius: 30px;
        text-decoration: none;
        box-shadow: 0 4px 10px rgba(30, 144, 255, 0.4);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
        display: inline-block;
    }

    .btn-detail:hover {
        background-color: #1565c0;
        box-shadow: 0 6px 14px rgba(21, 101, 192, 0.6);
    }

    .no-lowongan {
        text-align: center;
        font-size: 1.2rem;
        color: #666;
        padding: 40px 0;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .hero-loker {
            aspect-ratio: 16 / 9;
        }

        .hero-loker h1 {
            font-size: 1.5rem;
        }

        .hero-loker p {
            font-size: 0.95rem;
        }
    }
</style>

<div class="hero-loker">
    <div class="hero-loker-content">
        <h1>Bergabunglah Bersama Kami</h1>
        <p>Temukan peluang karir terbaik untuk berkontribusi dalam membangun pasar yang modern, tertib, dan mensejahterakan masyarakat.</p>
    </div>
</div>

<div id="lowongan" class="loker-section">
    <div class="loker-grid">
        @forelse($lokers as $loker)
            <div class="loker-card">
                <div class="loker-title">📌 {{ $loker->nama }}</div>
                <div class="loker-meta">
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                    {{ \Carbon\Carbon::parse($loker->tanggal)->translatedFormat('d F Y') }}
                </div>
                <div class="loker-meta">
                    <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                    {{ \Illuminate\Support\Str::words(strip_tags($loker->syarat), 6, '...') }}
                </div>
                <div class="loker-snippet">
                    {{ \Illuminate\Support\Str::limit(strip_tags($loker->deskripsi), 90, '...') }}
                </div>
                <a href="{{ route('public.loker.show', $loker->id) }}" class="btn-detail">Lihat Selengkapnya</a>
            </div>
        @empty
            <div class="no-lowongan">Belum ada lowongan kerja tersedia 😢</div>
        @endforelse
    </div>
</div>
@endsection
