@extends('layouts.app')

@section('title', 'Daftar Jabatan')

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
    }

    .btn-hapus {
        background-color: #DC5F5F;
    }

    .btn-edit {
        background-color: #FFCE54;
        color: #333;
        padding: 6px 12px;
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
        cursor: not-allowed;
    }

    td.motivasi-cell {
        word-break: break-word;
    }

    td img {
        border-radius: 6px;
        object-fit: cover;
        max-width: 60px;
        max-height: 60px;
        display: block;
        margin: 0 auto;
    }
</style>

<div class="container mt-4">
    <h2 class="mb-3">Daftar Jabatan</h2>

    {{-- Flash message 'success' dihapus sesuai permintaan --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="action-buttons">
        <a href="{{ route('admin.jabatan.create') }}" class="btn-lucu btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Jabatan
        </a>
        <button id="deleteSelected" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>

    <form id="bulk-delete-form" action="{{ route('admin.jabatan.bulkDelete') }}" method="POST">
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
                        <th>Tanggal Masuk</th>
                        <th>Motivasi</th>
                        <th>Foto</th>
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
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d M Y') }}</td>
                        <td class="motivasi-cell" title="{{ $item->motivasi }}">
                            {{ Str::limit($item->motivasi, 50, '...') }}
                        </td>
                        <td class="text-center">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto {{ $item->nama }}">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.jabatan.edit', $item->id) }}" class="btn-lucu btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Data jabatan belum tersedia.</td>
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

        selectAll.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            toggleDeleteButton();
        });

        checkboxes.forEach(cb => cb.addEventListener('change', () => {
            if (!cb.checked) selectAll.checked = false;
            if ([...checkboxes].every(cb => cb.checked)) selectAll.checked = true;
            toggleDeleteButton();
        }));

        function toggleDeleteButton() {
            const anyChecked = [...checkboxes].some(cb => cb.checked);
            deleteSelectedBtn.disabled = !anyChecked;
        }

        deleteSelectedBtn.addEventListener('click', () => {
            if (!deleteSelectedBtn.disabled && confirm('Yakin ingin menghapus data terpilih?')) {
                bulkDeleteForm.submit();
            }
        });
    });
</script>
@endsection
