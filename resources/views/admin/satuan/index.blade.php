@extends('layouts.app')

@section('title', 'Daftar Satuan')

@section('content')
<style>
    /* Salin style tombol dari kategori agar seragam */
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
</style>

<div class="container mt-4">
    <h2 class="mb-3">Daftar Satuan</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="action-buttons">
        <a href="{{ route('admin.satuan.create') }}" class="btn-lucu btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Satuan
        </a>

        <button id="deleteSelected" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 40px;" class="text-center"><input type="checkbox" id="selectAll"></th>
                    <th>Nama Satuan</th>
                    <th style="width: 80px;" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($satuans->reverse() as $satuan)
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="item-checkbox" value="{{ $satuan->id }}">
                    </td>
                    <td>{{ $satuan->nama_satuan }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.satuan.edit', $satuan->id) }}" class="btn-lucu btn-edit" title="Edit">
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

        if (selectedIds.length > 0 && confirm('Apakah Anda yakin ingin menghapus satuan yang dipilih?')) {
            fetch('{{ route('admin.satuan.bulkDelete') }}', {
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
