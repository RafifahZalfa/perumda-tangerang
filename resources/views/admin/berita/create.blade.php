@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1 class="mb-4">Tambah Berita</h1>
        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="title">Judul</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="content">Isi</label>
                <textarea name="content" id="content" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Gambar</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                <div class="invalid-feedback">
                    Foto (opsional) harus berupa gambar (jpg, png, jpeg).
                </div>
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
                    <path d="M17 3H5a2 2 0 0 0-2 2v14l4-4h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM7 9h6v2H7V9zm0 4h4v2H7v-2z"/>
                </svg>
                Simpan
            </button>
        </form>
    </div>
@endsection
