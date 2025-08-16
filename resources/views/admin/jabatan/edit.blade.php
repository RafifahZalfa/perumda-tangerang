@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Edit Jabatan</h1>

    <form action="{{ route('admin.jabatan.update', $jabatan->id) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $jabatan->nama) }}" required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="jabatan" class="form-label">Jabatan</label>
            <input type="text" name="jabatan" id="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan', $jabatan->jabatan) }}" required>
            @error('jabatan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror" value="{{ old('tanggal_masuk', $jabatan->tanggal_masuk) }}" required>
            @error('tanggal_masuk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="motivasi" class="form-label">Motivasi</label>
            <textarea name="motivasi" id="motivasi" rows="4" class="form-control @error('motivasi') is-invalid @enderror" required>{{ old('motivasi', $jabatan->motivasi) }}</textarea>
            @error('motivasi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Bagian Foto Saat Ini --}}
        @if ($jabatan->foto)
        <div class="mb-3">
            <label for="current_foto" class="form-label">Foto Saat Ini</label>
            <div>
                <img src="{{ asset('storage/' . $jabatan->foto) }}" alt="Foto {{ $jabatan->nama }}" class="img-thumbnail" style="max-width: 100px;">
            </div>
        </div>
        @else
        <div class="mb-3">
            <small>Tidak ada foto saat ini</small>
        </div>
        @endif

        {{-- Input untuk Ganti Foto --}}
        <div class="mb-3">
            <label for="foto" class="form-label">Ganti Foto</label>
            <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/jpeg, image/png, image/jpg">
            @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="invalid-feedback">
                    Foto (opsional) harus berupa gambar (jpg, png, jpeg).
                </div>
            @enderror
        </div>

        <style>
            .save-button {
                background-color: #4a83c4;
                color: white;
                border: none;
                padding: 8px 14px;
                font-size: 0.875rem;
                border-radius: 6px;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                transition: background-color 0.3s ease;
            }
            .save-button:hover {
                background-color: #3a6ea5;
            }
            .save-button svg {
                width: 16px;
                height: 16px;
                transition: transform 0.3s ease;
            }
            .save-button:hover svg {
                transform: rotate(-10deg) scale(1.05);
            }
        </style>

        <button type="submit" class="save-button">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z"/>
            </svg>
            Simpan
        </button>
    </form>
</div>
@endsection
