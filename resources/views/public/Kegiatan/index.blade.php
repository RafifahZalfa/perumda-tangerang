@extends('layouts.layout')

@section('title', 'Kegiatan - Perumda Pasar Kota Tangerang')

@include('partials.accessibility')

@section('content')
<style>
    .section-kegiatan {
        margin-top: 10px !important; /* lebih rapat ke header */
    }

    .hover-zoom:hover {
        transform: translateY(-5px) scale(1.02);
        transition: all 0.3s ease-in-out;
    }

    @media (max-width: 576px) {
        .card-title {
            font-size: 1rem;
        }
        .card {
            margin-left: auto;
            margin-right: auto;
        }
    }
</style>

<div class="container section-kegiatan">
    <div class="text-center mb-4">
        <h2 class="text-2xl font-bold text-blue-800">Kegiatan</h2>
        <p class="text-muted">Yuk intip kegiatan seru kami! 🎉</p>
    </div>

    <div class="d-flex justify-content-center">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4 justify-content-center">
            @foreach($kegiatan->sortByDesc('event_date') as $item)
                <div class="col d-flex justify-content-center">
                    <a href="{{ route('kegiatan.detail', $item->id) }}" class="text-decoration-none text-dark w-100" style="max-width: 320px;">
                        <div class="card border-0 shadow-lg rounded-4 h-100 hover-zoom" style="transition: 0.3s;">
                            <img src="{{ asset('storage/' . $item->image_path) }}"
                                 class="card-img-top rounded-top-4"
                                 alt="{{ $item->title }}"
                                 style="object-fit: cover; height: 180px;">
                            <div class="card-body px-3 py-2">
                                <h5 class="card-title text-truncate fw-semibold" title="{{ $item->title }}">
                                    🎯 {{ $item->title }}
                                </h5>
                            </div>
                            <div class="card-footer bg-light text-center rounded-bottom-4 py-2">
                                <small class="text-muted">
                                    🕒 {{ \Carbon\Carbon::parse($item->updated_at)->translatedFormat('d F Y') }}
                                </small>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
