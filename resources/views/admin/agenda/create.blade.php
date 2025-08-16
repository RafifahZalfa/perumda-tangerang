@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tambah Agenda</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.agenda.store') }}">
        @csrf
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-4">
            <label>Deskripsi <span class="text-muted">(Opsional)</span></label>
            <textarea name="deskripsi" rows="5" class="form-control" placeholder="Tuliskan deskripsi agenda jika ada..."></textarea>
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
