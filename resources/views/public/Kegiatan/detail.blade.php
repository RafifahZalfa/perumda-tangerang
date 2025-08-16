@extends('layouts.layout')

@section('title', 'Detail Kegiatan - Perumda Pasar Kota Tangerang')

@include('partials.accessibility')

@section('content')
<div class="container my-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold" style="color: #2e5a87;">{{ $kegiatan->title }}</h2>
    </div>

    <div class="d-flex justify-content-center">
        <div class="card shadow-lg border-0 rounded-4" style="max-width: 800px;">
            {{-- Gambar yang bisa diklik untuk full view --}}
            <a href="javascript:void(0);" onclick="showFullImage('{{ asset('storage/' . $kegiatan->image_path) }}')">
                <img src="{{ asset('storage/' . $kegiatan->image_path) }}"
                    class="card-img-top rounded-top-4"
                    alt="{{ $kegiatan->title }}"
                    style="width: 100%; height: 320px; object-fit: contain; background: #f8f9fa;">
            </a>
            
            <div class="card-body px-4 py-3">
                <p class="mb-3">
                    <span class="fw-semibold text-dark">
                        <i class="fa-solid fa-align-left me-2 text-info"></i>Deskripsi:
                    </span><br>
                    <span class="text-muted">{{ $kegiatan->description }}</span>
                </p>
                <p class="mb-3">
                    <span class="fw-semibold text-dark">
                        <i class="fa-solid fa-location-dot me-2 text-danger"></i>Lokasi:
                    </span><br>
                    <span class="text-muted">{{ $kegiatan->location }}</span>
                </p>
                <p class="mb-0">
                    <span class="fw-semibold text-dark">
                        <i class="fa-solid fa-calendar-days me-2 text-success"></i>Tanggal Kegiatan:
                    </span><br>
                    <span class="text-muted">{{ \Carbon\Carbon::parse($kegiatan->event_date)->translatedFormat('d F Y') }}</span>
                </p>
            </div>

            <div class="card-footer bg-light text-center rounded-bottom-4">
                <small class="text-muted">
                    🕒 Terakhir diperbarui {{ \Carbon\Carbon::parse($kegiatan->updated_at)->translatedFormat('d F Y') }}
                </small>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('kegiatan.index') }}" 
           class="btn-kegiatan-back px-4 py-2 rounded-pill shadow-sm">
           🔙 Kembali ke Daftar Kegiatan
        </a>
    </div>
</div>

{{-- Modal gambar full --}}
<div id="imageModal" onclick="closeFullImage()" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); z-index: 9999; justify-content: center; align-items: center;">
    <img id="fullImage" src="" alt="Full Image" style="max-width: 95%; max-height: 95%; border-radius: 10px;">
</div>

<style>
    .btn-kegiatan-back {
        border: 1px solid #2e5a87;
        color: #2e5a87;
        text-decoration: none;
        transition: background-color 0.3s ease, color 0.3s ease;
    }
    .btn-kegiatan-back:hover {
        background-color: #2e5a87;
        color: #fff;
    }

    @media (max-width: 768px) {
        #fullImage {
            width: 90%;
        }
    }
</style>

<script>
    function showFullImage(src) {
        document.getElementById('fullImage').src = src;
        document.getElementById('imageModal').style.display = 'flex';
    }

    function closeFullImage() {
        document.getElementById('imageModal').style.display = 'none';
    }
</script>
@endsection
