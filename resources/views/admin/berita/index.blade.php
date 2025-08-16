@extends('layouts.app')

@section('title', 'Daftar Berita')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<style>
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
</style>

<div class="container mt-4">
    <h1 class="mb-4">Daftar Berita</h1>

    <div class="action-buttons">
        <a href="{{ route('admin.berita.create') }}" class="btn-lucu btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Berita
        </a>

        <button id="deleteSelected" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>

    @if($beritas->count() > 0)
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 40px;" class="text-center">
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th style="width: 160px;" class="text-center">Gambar</th>
                    <th style="width: 80px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($beritas->reverse() as $berita)
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="item-checkbox" value="{{ $berita->id }}">
                    </td>
                    <td>{{ $berita->title }}</td>
                    <td>{{ Str::limit($berita->content, 80) }}</td>
                    <td class="text-center">
                        @if($berita->image)
                            <img src="{{ asset('storage/' . $berita->image) }}" alt="Gambar Berita" style="max-width: 150px; height: auto; border-radius: 4px;">
                        @else
                            <span class="text-muted">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn-lucu btn-edit" style="background-color: #FFCE54; color: #333; padding: 6px 12px;">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <p class="alert alert-warning">Tidak ada berita yang tersedia.</p>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const selectAll = document.getElementById('selectAll');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const deleteSelectedButton = document.getElementById('deleteSelected');

        // Pilih semua checkbox
        selectAll.addEventListener('change', () => {
            const isChecked = selectAll.checked;
            itemCheckboxes.forEach(checkbox => checkbox.checked = isChecked);
            toggleDeleteButton();
        });

        // Periksa checkbox satu per satu
        itemCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                if (!checkbox.checked) {
                    selectAll.checked = false;
                } else {
                    const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
                    selectAll.checked = allChecked;
                }
                toggleDeleteButton();
            });
        });

        // Aktifkan atau nonaktifkan tombol hapus
        function toggleDeleteButton() {
            const anyChecked = Array.from(itemCheckboxes).some(checkbox => checkbox.checked);
            deleteSelectedButton.disabled = !anyChecked;
        }

        // Aksi hapus terpilih
        deleteSelectedButton.addEventListener('click', () => {
            const selectedIds = Array.from(itemCheckboxes)
                .filter(checkbox => checkbox.checked)
                .map(checkbox => checkbox.value);

            if (selectedIds.length > 0 && confirm('Apakah Anda yakin ingin menghapus berita yang dipilih?')) {
                fetch('{{ route('admin.berita.bulkDelete') }}', {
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
