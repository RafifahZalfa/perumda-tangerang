@extends('layouts.app')

@section('title', 'Daftar Pasar')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<div class="container">
    <h2 class="mb-3">Daftar Pasar</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3 tombol-atas">
        <a href="{{ route('admin.pasar.create') }}" class="btn-lucu btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Pasar
        </a>
        <button id="bulkDelete" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-xs md:text-sm text-gray-700 border border-gray-300">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-2 py-1 border text-center"><input type="checkbox" id="selectAll"></th>
                    <th class="px-2 py-1 border">Nama</th>
                    <th class="px-2 py-1 border">Lokasi</th>
                    <th class="px-2 py-1 border">Luas Lahan</th>
                    <th class="px-2 py-1 border">Luas Bangunan</th>
                    <th class="px-2 py-1 border">Status</th>
                    <th class="px-2 py-1 border">Pemilik</th>
                    <th class="px-2 py-1 border">Dikelola</th>
                    <th class="px-2 py-1 border">Jml Kios</th>
                    <th class="px-2 py-1 border">Jml Los</th>
                    <th class="px-2 py-1 border">Jml Lapak</th>
                    <th class="px-2 py-1 border">Total R.Dagang</th>
                    <th class="px-2 py-1 border">Jml PKL Luar</th>
                    <th class="px-2 py-1 border">Lat</th>
                    <th class="px-2 py-1 border">Long</th>
                    <th class="px-2 py-1 border">Deskripsi</th>
                    <th class="px-2 py-1 border">Foto</th>
                    <th class="px-2 py-1 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pasars->reverse() as $pasar)
                    <tr class="hover:bg-gray-50">
                        <td class="px-2 py-1 border text-center">
                            <input type="checkbox" class="pasar-checkbox" value="{{ $pasar->id }}">
                        </td>
                        <td class="px-2 py-1 border">{{ $pasar->nama_pasar }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->lokasi }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->luas_lahan }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->luas_bangunan }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->status }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->pemilik }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->dikelola }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->jumlah_kios }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->jumlah_los }}</td>
                        <td class="px-2 py-1 border text-center">{{ $pasar->kapasitas }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->total_ruang_dagang }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->jumlah_pkl_luar }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->latitude ?? '-' }}</td>
                        <td class="px-2 py-1 border">{{ $pasar->longitude ?? '-' }}</td>
                        <td class="px-2 py-1 border" title="{{ $pasar->deskripsi }}">
                            {{ Str::limit($pasar->deskripsi, 40, '...') }}
                        </td>
                        <td class="px-2 py-1 border text-center">
                            @if($pasar->foto_pasar)
                                <img src="{{ asset('storage/' . $pasar->foto_pasar) }}" alt="Foto" width="60" class="rounded shadow-sm">
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-2 py-1 border text-center">
                            <a href="{{ route('admin.pasar.edit', $pasar->id) }}" class="btn-lucu btn-edit" title="Edit">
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
        const checkboxes = document.querySelectorAll('.pasar-checkbox');
        const bulkDeleteButton = document.getElementById('bulkDelete');

        selectAll.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            toggleBulkDeleteButton();
        });

        checkboxes.forEach(cb => cb.addEventListener('change', toggleBulkDeleteButton));

        function toggleBulkDeleteButton() {
            const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
            bulkDeleteButton.disabled = !anyChecked;
        }

        bulkDeleteButton.addEventListener('click', () => {
            const selectedIds = Array.from(checkboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);

            if (selectedIds.length > 0 && confirm('Yakin ingin menghapus pasar terpilih?')) {
                fetch('{{ route('admin.pasar.bulkDelete') }}', {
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
                        alert('Gagal menghapus data.');
                    }
                });
            }
        });
    });
</script>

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
        color: #888;
        border: none;
        cursor: not-allowed;
    }

    .tombol-atas {
        flex-wrap: wrap;
        gap: 10px;
    }

    @media (max-width: 576px) {
        .tombol-atas {
            flex-direction: column;
            align-items: stretch;
        }

        .tombol-atas a,
        .tombol-atas button {
            width: 100%;
        }

        table {
            font-size: 11px;
        }

        td img {
            width: 50px !important;
        }
    }
</style>
@endsection
