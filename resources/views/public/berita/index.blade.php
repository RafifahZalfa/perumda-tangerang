@extends('layouts.layout')

@section('title', 'Daftar Berita')

@section('content')
@include('partials.accessibility')

<div class="container py-4 pt-4 mt-3"> {{-- Naikin posisi kontainer --}}
    <h2 class="text-center mb-4 text-2xl font-bold text-blue-800" style="margin-top: -10px;">
        📮 Daftar Berita
    </h2>

    <div class="row g-2">
        @forelse($beritas as $item)
            <div class="col-12">
                <a href="{{ route('public.berita.show', $item->slug) }}" class="text-decoration-none">
                    <div class="card flex-row shadow-sm border-0 rounded-3 overflow-hidden h-100 align-items-center" style="min-height: 100px;">
                        <img src="{{ asset('storage/' . $item->image) }}"
                             class="img-fluid berita-img"
                             alt="{{ htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8') }}">
                        <div class="card-body d-flex flex-column justify-content-between py-2 px-3">
                            <div>
                                <h6 class="card-title mb-1">
                                    {{ Str::limit($item->title, 60) }}
                                </h6>
                                <p class="card-text text-muted small">
                                    {{ Str::limit($item->caption, 80) }}
                                </p>
                            </div>
                            <small class="text-muted mt-1" style="font-size: 0.7rem;">
                                {{ $item->created_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted" style="font-size: 0.9rem;">Tidak ada berita yang tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $beritas->links() }}
    </div>
</div>
@endsection

<style>
.berita-img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-right: 1px solid #eee;
    flex-shrink: 0;
    border-radius: 6px;
}

.card.flex-row {
    align-items: center;
}

.card-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: #5a7d9a;
}

.card-text {
    font-size: 0.8rem;
    margin-bottom: 0;
}

.card-body {
    padding: 0.5rem;
}

/* Untuk tampilan mobile */
@media (max-width: 576px) {
    .berita-img {
        width: 80px;
        height: 80px;
    }

    .card-title {
        font-size: 0.8rem;
    }

    .card-text {
        font-size: 0.75rem;
    }

    .row.g-2 {
        margin-left: auto;
        margin-right: auto;
        max-width: 95%;
    }

    .card.flex-row {
        margin-left: auto;
        margin-right: auto;
    }

    .col-12 {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
}
</style>
