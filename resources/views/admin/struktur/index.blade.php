@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-start">Struktur Organisasi</h1> <!-- Ubah hanya ini -->

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @elseif(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.struktur.create') }}" class="btn-lucu btn-tambah mb-3">
        <i class="fas fa-plus-circle"></i> Tambah Struktur
    </a>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                    <tr>
                        <td class="align-middle">{{ $item->judul }}</td>
                        <td class="align-middle" style="max-width: 200px; word-break: break-word;">
                            {{ Str::limit($item->deskripsi, 50) }}
                        </td>
                        <td class="align-middle">
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" width="100" class="img-fluid rounded" alt="Struktur Organisasi">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                        <td class="align-middle">
                            <a href="{{ route('admin.struktur.edit', $item->id) }}" class="btn-lucu btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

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

    /* Responsif tambahan */
    @media (max-width: 768px) {
        h1 {
            text-align: left !important;
            font-size: 1.5rem;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table th, table td {
            font-size: 14px;
            white-space: normal !important;
        }

        img.img-fluid {
            max-width: 80px;
            height: auto;
        }
    }
</style>
@endsection
