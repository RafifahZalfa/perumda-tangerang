@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Pesan Direksi</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('admin.pesan_direksi.create') }}" class="btn-lucu btn-tambah mb-3">
        <i class="fas fa-plus-circle"></i> Tambah Pesan
    </a>

    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle text-sm">
            <thead class="table-light">
                <tr class="text-center">
                    <th>Nama</th>
                    <th>Foto</th>
                    <th>Isi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanDireksis as $pesan)
                    <tr>
                        <td class="align-middle text-center">{{ $pesan->nama }}</td>
                        <td class="align-middle text-center">
                            @if($pesan->foto)
                                <img src="{{ asset('storage/' . $pesan->foto) }}" width="80" alt="Foto" style="object-fit: cover; border-radius: 8px;">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                        <td class="align-middle" style="font-size: 0.875rem;">
                            {{ Str::limit(strip_tags($pesan->isi), 80) }}
                        </td>
                        <td class="align-middle text-center">
                            <a href="{{ route('admin.pesan_direksi.edit', $pesan) }}" class="btn-lucu btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada pesan direksi.</td>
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
</style>
@endsection
