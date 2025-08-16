@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tambah Tupoksi</h1>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.tupoksi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label>Judul 1</label>
            <input type="text" name="judul_1" class="form-control @error('judul_1') is-invalid @enderror" required>
            @error('judul_1')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label>Deskripsi 1</label>
            <textarea name="deskripsi_1" rows="4" class="form-control @error('deskripsi_1') is-invalid @enderror" required></textarea>
            @error('deskripsi_1')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label>Judul 2</label>
            <input type="text" name="judul_2" class="form-control @error('judul_2') is-invalid @enderror" required>
            @error('judul_2')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label>Deskripsi 2</label>
            <textarea name="deskripsi_2" rows="4" class="form-control @error('deskripsi_2') is-invalid @enderror" required></textarea>
            @error('deskripsi_2')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Upload Gambar -->
        <div class="mb-3">
            <label for="foto_tupoksi" class="form-label">Gambar</label>
            <input type="file" name="foto_tupoksi" id="foto_tupoksi"
                   class="form-control @error('foto_tupoksi') is-invalid @enderror"
                   accept="image/*">
            @error('foto_tupoksi')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @else
                <div class="form-text">
                    Foto (opsional) harus berupa gambar (jpg, png, jpeg).
                </div>
            @enderror
        </div>

        <!-- Tombol Simpan -->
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

        <button class="save-button">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z"/>
            </svg>
            Simpan
        </button>
    </form>
</div>
@endsection
