@extends('layouts.app')

@section('title', 'Daftar Agenda')

@section('content')
<div class="container">
    <h2 class="mb-3">Daftar Agenda</h2>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tombol aksi atas --}}
    <div class="d-flex justify-content-between align-items-center mb-3 tombol-atas">
        <a href="{{ route('admin.agenda.create') }}" class="btn-lucu btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Agenda
        </a>
        <button id="bulkDelete" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>

    {{-- Tabel daftar agenda --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width: 40px;">
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                    <th class="text-center" style="width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agendas as $agenda)
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="agenda-checkbox" value="{{ $agenda->id }}">
                        </td>
                        <td>{{ $agenda->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d-m-Y') }}</td>
                        <td style="word-wrap: break-word; white-space: normal;" title="{{ $agenda->deskripsi }}">
                            {{ \Illuminate\Support\Str::limit($agenda->deskripsi, 50, '...') }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.agenda.edit', $agenda->id) }}" class="btn-lucu btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Script --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const selectAll = document.getElementById('selectAll');
        const agendaCheckboxes = document.querySelectorAll('.agenda-checkbox');
        const bulkDeleteButton = document.getElementById('bulkDelete');

        selectAll.addEventListener('change', () => {
            agendaCheckboxes.forEach(cb => cb.checked = selectAll.checked);
            toggleBulkDeleteButton();
        });

        agendaCheckboxes.forEach(cb => cb.addEventListener('change', () => {
            if (!cb.checked) selectAll.checked = false;
            if (Array.from(agendaCheckboxes).every(cb => cb.checked)) {
                selectAll.checked = true;
            }
            toggleBulkDeleteButton();
        }));

        function toggleBulkDeleteButton() {
            const anyChecked = Array.from(agendaCheckboxes).some(cb => cb.checked);
            bulkDeleteButton.disabled = !anyChecked;
        }

        bulkDeleteButton.addEventListener('click', () => {
            const selectedIds = Array.from(agendaCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);

            if (selectedIds.length > 0 && confirm('Yakin ingin menghapus agenda terpilih?')) {
                fetch('{{ route('admin.agenda.bulkDelete') }}', {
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
        color: #888;
        border: none;
        cursor: not-allowed;
    }

    /* Responsif untuk HP */
    @media (max-width: 576px) {
        .tombol-atas {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .tombol-atas a,
        .tombol-atas button {
            width: 100%;
        }
    }
</style>
@endsection
