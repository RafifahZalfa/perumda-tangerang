@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Daftar Visi & Misi</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @elseif(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.visi_misi.create') }}" class="btn-lucu btn-tambah mb-3">
        <i class="fas fa-plus-circle"></i> Tambah Visi & Misi
    </a>

    <!-- TABEL RESPONSIF -->
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Judul 1</th>
                    <th>Deskripsi 1</th>
                    <th>Judul 2</th>
                    <th>Deskripsi 2</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($visiMisi as $item)
                    <tr>
                        <td>{{ $item->judul_1 }}</td>
                        <td>{{ $item->deskripsi_1 }}</td>
                        <td>{{ $item->judul_2 }}</td>
                        <td>{{ $item->deskripsi_2 }}</td>
                        <td>
                            @if($item->foto_visimisi)
                                <img src="{{ asset('storage/' . $item->foto_visimisi) }}" alt="Foto Visi & Misi" class="img-fluid" width="100">
                            @else
                                Tidak ada foto
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.visi_misi.edit', $item->id) }}" class="btn-lucu btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Tambahan CSS -->
<style>
    .btn-lucu {
        border-radius: 12px;
        font-weight: 500;
        padding: 8px 16px;
        font-size: 14px;
        transition: all 0.2s ease-in-out;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .btn-tambah {
        background-color: #3BAFDA;
        color: #fff;
        border: 1px solid transparent;
    }

    .btn-edit {
        background-color: #FFCE54;
        color: #333;
        border: 1px solid transparent;
        padding: 6px 12px;
    }

    .btn-lucu:hover {
        opacity: 0.9;
        transform: scale(1.02);
    }

    /* Responsif khusus tampilan HP */
    @media (max-width: 768px) {
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table.table {
            min-width: 700px; /* agar tidak rusak di layar kecil */
        }
    }
</style>
@endsection
