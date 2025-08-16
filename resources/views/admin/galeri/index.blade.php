@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Daftar Galeri</h1>

    @if(session('success'))
        <div id="success-alert" class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div id="error-alert" class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('admin.galeri.create') }}" class="btn-lucu btn-tambah mb-3">
        <i class="fas fa-plus-circle"></i> Tambah Galeri
    </a>

    @foreach($galeris as $galeri)
    <div class="card mb-3 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center py-2 px-3" style="font-size: 0.85rem; font-weight: 700;">
            <strong>Galeri ID: {{ $galeri->id }}</strong>
            <div>
                <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="btn-lucu btn-edit me-2 py-1 px-2">
                    <i class="fas fa-edit"></i>
                </a>
                <form method="POST" action="{{ route('admin.galeri.destroy', $galeri->id) }}" onsubmit="return confirm('Yakin ingin menghapus galeri ini?')" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-lucu btn-hapus py-1 px-2">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="card-body py-3 px-3">
            <div class="row mb-2 align-items-center">
                <div class="col-auto">
                    <img src="{{ asset('storage/' . $galeri->foto_sampul) }}" 
                         class="img-fluid rounded" 
                         alt="Foto Sampul" 
                         style="max-width: 100px; height: auto;">
                </div>
                <div class="col ps-3">
                    <p style="font-size: 0.85rem; margin-bottom: 0;">
                        <strong>Deskripsi:</strong> {{ $galeri->deskripsi }}
                    </p>
                </div>
            </div>

            @if($galeri->album_photos->count())
            <hr class="my-2">
            <h5 style="font-size: 1rem; margin-bottom: 0.5rem;">Foto Album</h5>
            <div class="row g-2">
                @foreach($galeri->album_photos as $foto)
                <div class="col-auto">
                    <div class="position-relative" style="width: 70px;">
                        <img src="{{ asset('storage/' . $foto->foto) }}" 
                             class="img-thumbnail" 
                             alt="Foto Album" 
                             style="width: 70px; height: auto;">
                        <form method="POST" action="{{ route('admin.galeri.album.destroy', $foto->id) }}" 
                              onsubmit="return confirm('Yakin ingin menghapus foto ini?')" 
                              class="position-absolute top-0 end-0 m-0" style="z-index: 10;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger p-0" style="font-size: 0.6rem; line-height: 1; width: 18px; height: 18px;">✕</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @else
                <p class="text-muted" style="font-size: 0.85rem; margin-top: 0.3rem;">Belum ada foto album.</p>
            @endif
        </div>
    </div>
    @endforeach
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

    .btn-hapus {
        background-color: #DA4453;
        color: #fff;
        border: 1px solid transparent;
        padding: 6px 12px;
    }

    .btn-lucu:hover {
        opacity: 0.9;
        transform: scale(1.02);
    }
</style>

<script>
    setTimeout(() => {
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            successAlert.style.transition = 'opacity 0.5s ease';
            successAlert.style.opacity = '0';
            setTimeout(() => successAlert.remove(), 500);
        }
        const errorAlert = document.getElementById('error-alert');
        if (errorAlert) {
            errorAlert.style.transition = 'opacity 0.5s ease';
            errorAlert.style.opacity = '0';
            setTimeout(() => errorAlert.remove(), 500);
        }
    }, 3000);
</script>
@endsection
