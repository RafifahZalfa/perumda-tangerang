@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2>Tambah Pesan Direksi</h2>
        <form action="{{ route('admin.pesan_direksi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" required value="{{ old('nama') }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Gambar</label>
                <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @else
                    <div class="invalid-feedback">Foto (opsional) harus berupa gambar (jpg, png, jpeg).</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label">Isi Pesan</label>
                <textarea name="isi" id="isi" rows="5" class="form-control @error('isi') is-invalid @enderror" required>{{ old('isi') }}</textarea>
                @error('isi')
                    <div class="invalid-feedback">{{ $message }}</div>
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

            <button class="save-button">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z" />
                </svg>
                Simpan
            </button>
        </form>
    </div>
@endsection
