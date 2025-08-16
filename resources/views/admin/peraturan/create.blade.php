@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Peraturan</h2>
    <form action="{{ route('admin.peraturan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Upload PDF</label>
            <input type="file" name="pdf" class="form-control" accept="application/pdf" required>
        </div>

        <style>
            .save-button {
                background-color: #4a83c4;
                color: white;
                border: none;
                padding: 6px 12px;
                font-size: 0.85rem;
                border-radius: 6px;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }

            .save-button svg {
                width: 16px;
                height: 16px;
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
