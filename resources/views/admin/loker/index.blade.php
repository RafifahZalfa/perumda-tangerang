@extends('layouts.app')

@section('title', 'Daftar Lowongan Kerja')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Daftar Lowongan Kerja</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Tombol aksi atas --}}
    <div class="d-flex justify-content-between align-items-center mb-3 tombol-aksi">
        <a href="{{ route('admin.loker.create') }}" class="btn-lucu btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Loker
        </a>
        <button id="bulkDelete" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>

    {{-- Tabel daftar lowongan --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 40px;">
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Nama Posisi</th>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                    <th>Syarat</th>
                    <th>Cara Melamar</th>
                    <th class="text-center" style="width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lokers as $loker)
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="loker-checkbox" value="{{ $loker->id }}">
                    </td>
                    <td>{{ $loker->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($loker->tanggal)->format('d-m-Y') }}</td>
                    <td title="{{ $loker->deskripsi }}">{{ \Illuminate\Support\Str::limit($loker->deskripsi, 50) }}</td>
                    <td title="{{ $loker->syarat }}">{{ \Illuminate\Support\Str::limit($loker->syarat, 50) }}</td>
                    <td title="{{ $loker->cara_melamar }}">{{ \Illuminate\Support\Str::limit($loker->cara_melamar, 50) }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.loker.edit', $loker->id) }}" class="btn-lucu btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Script for Bulk Delete --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.loker-checkbox');
    const bulkDeleteButton = document.getElementById('bulkDelete');

    selectAll.addEventListener('change', () => {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        toggleBulkDeleteButton();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', () => {
        if (!cb.checked) selectAll.checked = false;
        if ([...checkboxes].every(cb => cb.checked)) selectAll.checked = true;
        toggleBulkDeleteButton();
    }));

    function toggleBulkDeleteButton() {
        const anyChecked = [...checkboxes].some(cb => cb.checked);
        bulkDeleteButton.disabled = !anyChecked;
    }

    bulkDeleteButton.addEventListener('click', () => {
        const selectedIds = [...checkboxes].filter(cb => cb.checked).map(cb => cb.value);

        if(selectedIds.length > 0 && confirm('Yakin ingin menghapus loker terpilih?')) {
            fetch('{{ route('admin.loker.bulkDelete') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids: selectedIds })
            })
            .then(response => {
                if(response.ok) {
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

{{-- CSS Tombol & Responsif --}}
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
        cursor: pointer;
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
    }

    .btn-lucu:hover:not(:disabled) {
        opacity: 0.9;
        transform: scale(1.02);
    }

    .btn-lucu:disabled {
        background-color: #ccc;
        color: #666;
        cursor: not-allowed;
        transform: none;
    }

    /* Responsive: tombol di HP ditumpuk dan full-width */
    @media (max-width: 576px) {
        .tombol-aksi {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .tombol-aksi a,
        .tombol-aksi button {
            width: 100%;
        }
    }
</style>
@endsection
