@extends('layouts.app')

@section('title', 'Daftar Pimpinan')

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
        cursor: pointer;
        border: none;
        color: white;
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
        cursor: pointer;
        justify-content: center;
        width: 36px;
        height: 36px;
    }

    .btn-lucu:hover:not(:disabled) {
        opacity: 0.9;
        transform: scale(1.02);
    }

    .btn-lucu:disabled {
        background-color: #ccc;
        color: #888;
        border: none;
        cursor: not-allowed;
    }

    td.motivasi-cell {
        word-wrap: break-word;
        white-space: normal;
        max-width: 300px;
    }

    img.img-thumbnail {
        max-width: 80px;
        height: auto;
    }
</style>

<div class="container mt-4">
    <h2 class="mb-3">Daftar Pimpinan</h2>

    {{-- Pesan sukses dan error dihapus --}}

    <div class="action-buttons">
        <a href="{{ route('admin.pimpinan.create') }}" class="btn-lucu btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Pimpinan
        </a>
        <button id="deleteSelected" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>

    <form id="bulk-delete-form" action="{{ route('admin.pimpinan.bulkDelete') }}" method="POST">
        @csrf
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 40px;">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Motivasi</th>
                        <th style="width: 100px;" class="text-center">Foto</th>
                        <th class="text-center" style="width: 60px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jabatans as $item)
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="item-checkbox" name="ids[]" value="{{ $item->id }}">
                        </td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->jabatan }}</td>
                        <td class="motivasi-cell" title="{{ $item->motivasi }}">
                            {{ Str::limit($item->motivasi, 50, '...') }}
                        </td>
                        <td class="text-center">
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto" class="img-thumbnail">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.pimpinan.edit', $item->id) }}" class="btn-lucu btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Data pimpinan belum tersedia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.item-checkbox');
        const deleteSelectedBtn = document.getElementById('deleteSelected');
        const bulkDeleteForm = document.getElementById('bulk-delete-form');

        // Toggle all checkboxes
        selectAll.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            toggleDeleteButton();
        });

        // Individual checkbox toggle
        checkboxes.forEach(cb => cb.addEventListener('change', () => {
            if (!cb.checked) selectAll.checked = false;
            if ([...checkboxes].every(cb => cb.checked)) selectAll.checked = true;
            toggleDeleteButton();
        }));

        function toggleDeleteButton() {
            const anyChecked = [...checkboxes].some(cb => cb.checked);
            deleteSelectedBtn.disabled = !anyChecked;
        }

        // Bulk delete handler
        deleteSelectedBtn.addEventListener('click', () => {
            if (!deleteSelectedBtn.disabled && confirm('Yakin ingin menghapus pimpinan terpilih?')) {
                bulkDeleteForm.submit();
            }
        });
    });
</script>
@endsection
