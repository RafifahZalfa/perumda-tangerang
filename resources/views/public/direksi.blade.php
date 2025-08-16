@extends('layouts.layout')

@section('title', 'Perumda Pasar Kota Tangerang')
@include('partials.accessibility')

@section('content')
<style>
    @media (max-width: 576px) {
        .direksi-wrapper {
            padding: 0 !important;
        }

        .direksi-card {
            background: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 1rem 1rem 2rem !important;
            width: 100vw !important;
            margin: 0 !important;
        }

        .foto-direksi {
            width: 140px !important;
            height: 140px !important;
        }

        .direksi-text {
            font-size: 1rem;
        }

        .nama-direksi {
            font-size: 1.2rem !important;
        }

        .direksi-header h2 {
            font-size: 1.4rem !important;
        }
    }
</style>

<section class="pesan-direksi py-4" style="background: linear-gradient(135deg, #d1e7ff, #f0f8ff); font-family: 'Poppins', sans-serif;">
    <div class="container direksi-wrapper">
        <div class="direksi-card p-4 rounded-4 position-relative bg-white"
            style="box-shadow: 0 4px 20px rgba(58, 110, 165, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease;">
            
            <div class="direksi-header text-center mb-3">
                <h2 class="fw-semibold" style="font-size: 1.5rem; letter-spacing: 1.2px; color: #000; text-transform: none;">
                    Pesan Direksi
                </h2>
            </div>

            @if($pesanDireksi)
                <div class="direksi-body text-center mb-3">
                    @if($pesanDireksi->foto)
                        <div class="mx-auto mb-3 foto-direksi"
                             style="
                                width: 160px;
                                height: 160px;
                                border-radius: 50%;
                                overflow: hidden;
                                box-shadow: 0 0 12px rgba(58, 110, 165, 0.15);
                                transition: transform 0.3s ease;
                                cursor: pointer;
                             "
                             onmouseover="this.style.transform='scale(1.05)';"
                             onmouseout="this.style.transform='scale(1)';"
                        >
                            <img src="{{ asset('storage/' . $pesanDireksi->foto) }}" alt="direksi"
                                 class="img-fluid w-100 h-100" 
                                 style="
                                    object-fit: cover;
                                    border-radius: 50%;
                                    display: block;
                                 ">
                        </div>
                    @endif
                    <p class="nama-direksi fw-bold mt-2 mb-1" style="color: #000; font-size: 1.25rem;">
                        {{ $pesanDireksi->nama }}
                    </p>
                </div>

                @php
                    function isiToParagraphs($text) {
                        $paragraphs = preg_split('/\r\n\r\n|\n\n|\r\r/', trim($text));
                        return collect($paragraphs)->map(function($p) {
                            return '<p>' . e(trim($p)) . '</p>';
                        })->implode('');
                    }
                @endphp

                <div class="direksi-text px-3 px-md-5" style="font-size: 1rem; line-height: 1.5; color: #2c3e75;">
                    {!! isiToParagraphs($pesanDireksi->isi) !!}
                </div>
            @else
                <div class="alert alert-info text-center mb-0">Belum ada pesan dari direksi.</div>
            @endif
        </div>
    </div>
</section>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
@endsection
