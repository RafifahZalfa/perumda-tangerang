@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Daftar Produk</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form id="bulk-delete-form" action="{{ route('admin.products.bulkDelete') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk terpilih?')">
        @csrf

        <div class="action-buttons mb-3 d-flex justify-content-between flex-wrap gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn-lucu btn-tambah">
                <i class="fas fa-plus-circle"></i> Tambah Produk
            </a>
            <button type="submit" class="btn-lucu btn-hapus" id="deleteSelected" disabled>
                <i class="fas fa-trash-alt"></i> Hapus Terpilih
            </button>
        </div>

        @if($products->count())
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width:40px;">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center" style="width:100px;">Gambar</th>
                        <th class="text-center" style="width:100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="item-checkbox" name="ids[]" value="{{ $product->id }}">
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->kategori ? $product->kategori->nama_kategori : '-' }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td class="text-center">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="80" style="border-radius: 6px;">
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-lucu btn-edit" style="background-color: #FFCE54; color: #333; padding: 6px 12px;" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p class="alert alert-warning">Tidak ada produk yang tersedia.</p>
        @endif
    </form>
</div>

<style>
    .action-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    @media (max-width: 576px) {
        .action-buttons {
            flex-direction: column;
            align-items: stretch;
        }
        .action-buttons a,
        .action-buttons button {
            width: 100%;
        }
    }

    .btn-lucu {
        border-radius: 12px;
        font-weight: 600;
        padding: 8px 18px;
        font-size: 14px;
        transition: all 0.2s ease-in-out;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        border: 1px solid transparent;
    }

    .btn-tambah {
        background-color: #3BAFDA;
        color: #fff;
    }

    .btn-tambah:hover {
        background-color: #2a91bf;
    }

    .btn-hapus {
        background-color: #DC5F5F;
        color: #fff;
    }

    .btn-hapus:hover {
        background-color: #b84949;
    }

    .btn-lucu:disabled {
        background-color: #ccc;
        color: #888;
        border: none;
        cursor: not-allowed;
    }

    .btn-edit {
        border-radius: 12px;
        font-weight: 600;
        padding: 6px 12px;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        border: none;
        text-decoration: none;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectAll = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const deleteSelectedButton = document.getElementById('deleteSelected');

    selectAll.addEventListener('change', () => {
        itemCheckboxes.forEach(cb => cb.checked = selectAll.checked);
        toggleDeleteButton();
    });

    itemCheckboxes.forEach(cb => {
        cb.addEventListener('change', () => {
            if (!cb.checked) {
                selectAll.checked = false;
            } else {
                const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
                selectAll.checked = allChecked;
            }
            toggleDeleteButton();
        });
    });

    function toggleDeleteButton() {
        const anyChecked = Array.from(itemCheckboxes).some(cb => cb.checked);
        deleteSelectedButton.disabled = !anyChecked;
    }
});
</script>
@endsection