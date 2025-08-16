@extends('layouts.app')

@section('title', 'Tupoksi')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Tupoksi</h1>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('admin.tupoksi.create') }}" class="btn-lucu btn-tambah mb-3">
        <i class="fas fa-plus-circle"></i> Tambah Tupoksi
    </a>

    <!-- Tabel Tupoksi -->
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="thead-dark">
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
                @forelse($tupoksis as $item)
                    <tr>
                        <td>{{ $item->judul_1 }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->deskripsi_1, 50) }}</td>
                        <td>{{ $item->judul_2 }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->deskripsi_2, 50) }}</td>
                        <td>
                            @if($item->foto_tupoksi)
                                <img src="{{ asset('storage/' . $item->foto_tupoksi) }}" width="100" class="img-thumbnail" alt="Foto Tupoksi">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.tupoksi.edit', $item->id) }}" class="btn-lucu btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data Tupoksi</td>
                    </tr>
                @endforelse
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

    @media (max-width: 576px) {
        .btn-lucu {
            font-size: 12px;
            padding: 6px 10px;
        }

        img.img-thumbnail {
            width: 80px;
        }
    }
</style>
@endsection
