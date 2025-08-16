@extends('layouts.app')

@section('title', 'Daftar Harga Komoditas')

@section('content')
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
    <h2 class="mb-3">Daftar Harga Komoditas</h2>

    @if(session('success'))
        <div class="alert alert-success" id="success-alert">{{ session('success') }}</div>
    @endif

    <div class="action-buttons">
        <a href="{{ route('admin.harga_akomodasi.create') }}" class="btn-lucu btn-tambah">
            <i class="fas fa-plus-circle"></i> Tambah Harga Komoditas
        </a>

        <button id="deleteSelected" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash-alt"></i> Hapus Terpilih
        </button>
    </div>

    {{-- Filter --}}
    <form method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-3">
                <select name="kategori_id" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                           {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="pasar_id" class="form-control">
                    <option value="">-- Pilih Pasar --</option>
                    @foreach ($pasars as $pasar)
                        <option value="{{ $pasar->id }}" {{ request('pasar_id') == $pasar->id ? 'selected' : '' }}>
                            {{ $pasar->nama_pasar }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="satuan_id" class="form-control">
                    <option value="">-- Pilih Satuan --</option>
                    @foreach ($satuans as $satuan)
                        <option value="{{ $satuan->id }}" {{ request('satuan_id') == $satuan->id ? 'selected' : '' }}>
                           {{ $satuan->nama_satuan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="month" name="bulan" class="form-control" value="{{ request('bulan') }}">
            </div>
        </div>
        <div class="mt-2">
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="{{ route('admin.harga_akomodasi.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        </div>
    </form>

       <div class="table-responsive">
        <table class="table table-modern table-bordered">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center"><input type="checkbox" id="selectAll"></th>
                    <th>Nama</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Pasar</th>
                    <th>Tanggal</th>
                    <th class="text-center" style="width: 70px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
               @foreach($harga_akomodasis as $harga)
                <tr>
                   <td class="text-center">
                        <input type="checkbox" class="item-checkbox" value="{{ $harga->id }}">
                    </td>
                    <td>{{ $harga->nama_akomodasi }}</td>
                    <td>{{ $harga->satuan->nama_satuan ?? '-' }}</td>
                    <td>Rp {{ number_format($harga->harga, 0, ',', '.') }}</td>
                    <td>{{ $harga->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $harga->pasar->nama_pasar ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($harga->akomodasi_date)->format('d-m-Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.harga_akomodasi.edit', $harga->id) }}" class="btn-lucu btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $harga_akomodasis->withQueryString()->links() }}
    </div>
</div>
@endsection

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

        if (selectedIds.length > 0 && confirm('Apakah Anda yakin ingin menghapus data harga komoditas yang dipilih?')) {
            fetch('{{ route('admin.harga_akomodasi.bulkDelete') }}', {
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
