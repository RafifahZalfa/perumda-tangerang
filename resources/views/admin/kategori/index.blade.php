@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<style>
    th.foto-kategori-header {
        font-weight: 700;
        font-size: 1.1rem;
    }

    .action-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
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

    /* Tombol lucu */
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

    .btn-hapus {
        background-color: #DC5F5F;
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

    .btn-lucu:disabled {
        background-color: #ccc;
        color: #888;
        border: none;
        cursor: not-allowed;
    }
</style>

<div class="container mt-4">
    <h2 class="mb-3">Daftar Kategori</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="action-buttons">
        <a href="{{ route('admin.kategori.create') }}" class="btn-lucu btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Kategori
        </a>

        <button id="deleteSelected" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 40px;" class="text-center">
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Nama Kategori</th>
                    <th class="foto-kategori-header text-center" style="width: 140px;">Foto Kategori</th>
                    <th style="width: 80px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategori->reverse() as $item)
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="item-checkbox" value="{{ $item->id }}">
                        </td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td class="text-center">
                            @if($item->foto_kategori)
                                <img src="{{ asset('storage/' . $item->foto_kategori) }}" alt="{{ $item->nama_kategori }}" style="width: 100px; height: auto; border-radius: 4px;">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.kategori.edit', $item->id) }}" class="btn-lucu btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const selectAll = document.getElementById('selectAll');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const deleteSelectedButton = document.getElementById('deleteSelected');

        selectAll.addEventListener('change', () => {
            const checked = selectAll.checked;
            itemCheckboxes.forEach(cb => cb.checked = checked);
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

        deleteSelectedButton.addEventListener('click', () => {
            const selectedIds = Array.from(itemCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);

            if (selectedIds.length > 0 && confirm('Apakah Anda yakin ingin menghapus kategori yang dipilih?')) {
                fetch('{{ route('admin.kategori.bulkDelete') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: selectedIds })
                })
                .then(response => {
                    if (response.ok) {
                        location.reload();
                    } else {
                        alert('Terjadi kesalahan saat menghapus data.');
                    }
                })
                .catch(() => alert('Terjadi kesalahan koneksi.'));
            }
        });
    });
</script>
@endsection
