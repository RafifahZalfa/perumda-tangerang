@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 text-lg md:text-2xl font-bold text-gray-800">Data Transaksi</h1>

    @if($transactions->isEmpty())
        <div class="alert alert-info">Belum ada transaksi</div>
    @else
    <form action="{{ route('admin.transaction.bulkDelete') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi yang dipilih?')">
        @csrf
        @method('DELETE')

        <div class="d-flex flex-wrap justify-content-between mb-3 gap-2">
            <a href="{{ route('admin.transaction.exportPdf') }}" class="btn-lucu btn-pdf" target="_blank">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>

            <button type="submit" class="btn-lucu btn-hapus" id="bulkDeleteBtn" disabled>
                <i class="fas fa-trash-alt"></i> Hapus Terpilih
            </button>
        </div>

        <div class="table-responsive rounded shadow-sm bg-white">
            <table class="table-modern table-hover text-sm">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="checkAll"></th>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Pembayaran</th>
                        <th>Produk</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions->sortByDesc('created_at') as $transaction)
                        <tr>
                            <td><input type="checkbox" name="selected_ids[]" value="{{ $transaction->id }}" class="item-checkbox"></td>
                            <td>{{ $transaction->transaction_code ?? 'PPT' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $transaction->name }}</td>
                            <td>{{ $transaction->address }}</td>
                            <td>{{ $transaction->phone }}</td>
                            <td class="text-capitalize text-center">{{ $transaction->payment_method }}</td>
                            <td style="max-width:200px; overflow-y:auto;">
                                @php $cart = json_decode($transaction->cart_data, true) ?? []; @endphp
                                @forelse($cart as $item)
                                    <div class="mb-1">
                                        <strong>{{ $item['name'] ?? $item['product_name'] }}</strong><br>
                                        <small>Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }} | Qty: {{ $item['quantity'] ?? '-' }}</small>
                                    </div>
                                @empty
                                    <em>Data tidak tersedia</em>
                                @endforelse
                            </td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($transaction->created_at)->timezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </form>
    @endif
</div>

{{-- Style --}}
<style>
    body {
        background-color: #f5f7fa;
    }

    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
    }

    .table-modern thead tr {
        background-color: #f1f3f5;
        color: #333;
    }

    .table-modern th, .table-modern td {
        padding: 8px 12px;
        vertical-align: top;
        font-size: 13px;
        border: none;
    }

    .table-modern tbody tr {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        transition: 0.2s;
    }

    .table-modern tbody tr:hover {
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        background: #fafafa;
    }

    .table-modern tbody td {
        border-top: 1px solid #eee !important;
    }

    .btn-lucu {
        border-radius: 8px;
        font-weight: 500;
        padding: 8px 14px;
        font-size: 13px;
        transition: all 0.2s ease-in-out;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        border: none;
        color: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .btn-hapus {
        background: linear-gradient(45deg, #e74c3c, #c0392b);
    }

    .btn-pdf {
        background: linear-gradient(45deg, #d35400, #e67e22);
    }

    .btn-lucu:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.12);
    }

    .btn-lucu:disabled {
        background: #ccc;
        color: #888;
        cursor: not-allowed;
        box-shadow: none;
    }

    @media(max-width: 576px) {
        .table-modern th, .table-modern td {
            font-size: 11px;
            padding: 6px 8px;
        }

        .btn-lucu {
            width: 100%;
            justify-content: center;
        }
    }
</style>

{{-- Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkAll = document.getElementById('checkAll');
        const checkboxes = document.querySelectorAll('.item-checkbox');
        const deleteBtn = document.getElementById('bulkDeleteBtn');

        checkAll.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = checkAll.checked);
            toggleDeleteButton();
        });

        checkboxes.forEach(cb => cb.addEventListener('change', () => {
            if (!cb.checked) checkAll.checked = false;
            if ([...checkboxes].every(cb => cb.checked)) checkAll.checked = true;
            toggleDeleteButton();
        }));

        function toggleDeleteButton() {
            const anyChecked = [...checkboxes].some(cb => cb.checked);
            deleteBtn.disabled = !anyChecked;
        }
    });
</script>
@endsection
