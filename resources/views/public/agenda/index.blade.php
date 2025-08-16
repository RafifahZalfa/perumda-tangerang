@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<style>
    .agenda-card {
        background-color: #e6f0ff; /* biru sangat muda */
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 99, 255, 0.15);
        padding: 12px 16px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 12px;
        height: 100%;
    }
    .agenda-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 99, 255, 0.3);
    }
    .agenda-date {
        min-width: 65px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 0 0 2px #007bff;
        user-select: none;
        background: linear-gradient(180deg, #007bff 0%, #0056b3 100%);
        color: white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .agenda-date .month {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 4px 0;
        text-align: center;
        background-color: rgba(255, 255, 255, 0.15);
    }
    .agenda-date .day {
        font-size: 22px;
        font-weight: 900;
        text-align: center;
        padding: 8px 0 6px;
        line-height: 1;
        font-family: 'Courier New', Courier, monospace;
        letter-spacing: 2px;
    }
    .agenda-content h6 {
        font-size: 16px;
        font-weight: 700;
        color: #2e5a87; /* warna judul agenda item */
        margin-bottom: 6px;
        letter-spacing: 0.02em;
    }
    .agenda-content a {
        font-size: 13px;
        color: #0056b3;
        text-decoration: none;
        font-style: italic;
        transition: color 0.3s ease;
    }
    .agenda-content a:hover {
        color: #002e7a;
        text-decoration: underline;
    }
</style>

<div class="container py-4 pt-5 pt-md-4 mt-8">
    <h2 class="text-center mb-4 text-2xl font-bold text-blue-800">🗓 Agenda Kegiatan</h2>
    <p class="text-center text-muted mb-4" style="font-size: 16px;"> Agenda Perumda Pasar Kota Tangerang</p>

    <div class="row g-3 justify-content-center">
        @foreach($agendas as $agenda)
            <div class="col-xl-6 col-md-8 col-sm-10 col-12">
                <a href="{{ route('public.agenda.show', $agenda->id) }}" class="text-decoration-none">
                    <div class="agenda-card">
                        <div class="agenda-date">
                            <div class="month">{{ \Carbon\Carbon::parse($agenda->tanggal)->format('M') }}</div>
                            <div class="day">{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d') }}</div>
                        </div>
                        <div class="agenda-content">
                            <h6>📌 {{ $agenda->judul }}</h6>
                            <span>Baca Selengkapnya . . .</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection