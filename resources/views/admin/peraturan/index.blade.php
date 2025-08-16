@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Peraturan</h2>

    <!-- Tombol Tambah tanpa animasi -->
    <a href="{{ route('admin.peraturan.create') }}" class="btn-tambah mb-3">
        <i class="fas fa-plus-circle"></i> Tambah Peraturan
    </a>

    @foreach($peraturans as $item)
        <div class="card mb-2">
            <div class="card-body">
                <h5>{{ $item->judul }}</h5>
                <p>{{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ asset('storage/' . $item->pdf_path) }}" target="_blank" class="btn-mini btn-success">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="{{ route('admin.peraturan.edit', $item) }}" class="btn-mini btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.peraturan.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn-mini btn-hapus" type="submit">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<style>
    /* Tombol Tambah khusus tanpa animasi */
    .btn-tambah {
        border-radius: 12px;
        font-weight: 500;
        padding: 8px 16px;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background-color: #3BAFDA;
        color: #fff;
        border: 1px solid transparent;
        text-decoration: none;
    }

    /* Tombol kecil lainnya tetap animasi */
    .btn-mini {
        border-radius: 8px;
        font-weight: 500;
        padding: 5px 10px;
        font-size: 12px;
        transition: all 0.2s ease-in-out;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .btn-success {
        background-color: #5cb85c;
        color: #fff;
        border-color: transparent;
    }

    .btn-edit {
        background-color: #FFCE54;
        color: #333;
        border-color: transparent;
    }

    .btn-hapus {
        background-color: #DA4453;
        color: #fff;
        border-color: transparent;
    }

    /* Hanya animasi untuk tombol mini */
    .btn-mini:hover {
        opacity: 0.9;
        transform: scale(1.05);
        text-decoration: none;
        color: inherit;
    }
</style>
@endsection
