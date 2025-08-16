@extends('layouts.layout')

@section('title', 'Daftar Pesanan')

@include('partials.accessibility')

@section('content')
@php
    $statuses = [
        'belum bayar' => 'Belum Bayar',
        'dikemas' => 'Dikemas',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan'
    ];
@endphp

<div class="container py-5">

    {{-- Judul --}}
    <h2 class="mb-4 text-center fw-bold">Riwayat Pemesanan</h2>

    {{-- Tabel Pesanan --}}
    @if($transactions->isEmpty())
        <div class="alert alert-info text-center">Belum ada transaksi.</div>
    @else
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Produk</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                    @php
                        $status = strtolower(
                            $transaction->status_pembayaran === 'waiting_verification'
                                ? 'menunggu verifikasi'
                                : ($transaction->shipment->status ?? 'belum bayar')
                        );

                        $isBatal = $status === 'dibatalkan';

                        $isBisaDibatalkan = in_array($transaction->status_pembayaran, ['pending', 'waiting_verification']) &&
                                            (!isset($transaction->shipment->status) || $transaction->shipment->status === 'belum bayar');
                    @endphp
                    <tr class="{{ $isBatal ? 'table-danger fw-semibold' : '' }}">
                        <td data-label="ID Transaksi">{{ $transaction->transaction_code ?? 'PPT-' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $transaction->name }}</td>
                        <td class="text-start" style="max-width: 180px; white-space: normal;">{{ $transaction->address }}</td>
                        <td>{{ $transaction->phone }}</td>
                        <td>
                            @if($transaction->payment_method === 'qris')
                                <span class="badge bg-info text-dark">QRIS</span>
                            @elseif($transaction->payment_method === 'cod')
                                <span class="badge bg-secondary">COD</span>
                            @elseif($transaction->payment_method === 'transfer')
                                <span class="badge bg-dark">Transfer</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge 
                                {{ $isBatal ? 'bg-danger' : match($status) {
                                    'belum bayar' => 'bg-warning text-dark',
                                    'menunggu verifikasi' => 'bg-info text-dark',
                                    'dikemas' => 'bg-primary',
                                    'dikirim' => 'bg-info',
                                    'selesai' => 'bg-success',
                                    default => 'bg-secondary'
                                } }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td class="text-start">
                            <ul class="mb-0 ps-3 text-start">
                                @foreach ($transaction->details as $detail)
                                    <li>{{ $detail->product->name ?? '-' }} ({{ $detail->quantity }}x)</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="text-start">
                            @if($transaction->shipment)
                                @php
                                    $reason = $transaction->shipment->cancel_reason ?? $transaction->shipment->note ?? '-';
                                @endphp
                                @if($isBatal)
                                    <span class="text-danger fw-semibold">Dibatalkan: {{ $reason }}</span>
                                @else
                                    {{ $transaction->shipment->note ?? '-' }}
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td style="min-width: 250px;">
                            <a href="{{ route('public.pengiriman.show', $transaction->id) }}" class="btn btn-sm btn-outline-primary mb-2 w-100">Detail</a>

                            @if($isBisaDibatalkan)
                                <form method="POST" action="{{ route('public.pengiriman.cancel', $transaction->id) }}" class="cancel-form">
                                    @csrf
                                    <div class="mb-2">
                                        <select name="cancel_reason_select" class="form-select form-select-sm" onchange="toggleOtherReason(this, '{{ $transaction->id }}')" required>
                                            <option value="">-- Pilih Alasan --</option>
                                            <option value="Ingin mengganti pesanan">Ingin mengganti pesanan</option>
                                            <option value="Salah memasukkan alamat">Salah memasukkan alamat</option>
                                            <option value="Tidak jadi beli">Tidak jadi beli</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                    <div class="mb-2" style="display:none;" id="other_reason_wrapper_{{ $transaction->id }}">
                                        <textarea name="cancel_reason_other" class="form-control form-control-sm" id="other_reason_{{ $transaction->id }}" placeholder="Tuliskan alasan lain..."></textarea>
                                    </div>
                                    <input type="hidden" name="cancel_reason" id="cancel_reason_{{ $transaction->id }}">
                                    <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">Batalkan Pesanan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <audio id="notification-sound" src="{{ asset('notif.mp3') }}"></audio>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const pesanTableBody = document.querySelector('#pesanTableBody');
    const sound = new Audio('/notif.mp3'); // pastikan ini ada!
    let lastCheck = Date.now();

    setInterval(() => {
        fetch('{{ route('admin.pesan.checkNew') }}?since=' + lastCheck)
            .then(res => res.json())
            .then(data => {
                console.log("Data diterima:", data);

                if (data.newMessages.length > 0) {
                    sound.currentTime = 0;
                    sound.play().catch(e => console.log('Gagal play suara:', e));

                    data.newMessages.forEach(msg => {
                        const tr = document.createElement('tr');
                        tr.className = 'table-warning';
                        tr.innerHTML = `
                            <td><input type="checkbox" class="message-checkbox" value="${msg.id}"></td>
                            <td>${msg.name}</td>
                            <td><a href="https://mail.google.com/mail/?view=cm&fs=1&to=${msg.email}&su=Tanggapan%20dari%20Perumda%20Pasar&body=Halo%20${encodeURIComponent(msg.name)},%0AKami%20telah%20menerima%20pesan%20Anda." target="_blank" class="text-decoration-none text-primary">${msg.email}</a></td>
                            <td>${msg.message.substring(0,50)}...</td>
                            <td>${msg.created_at}</td>
                            <td class="text-center">
                                <a href="/admin/pesan/${msg.id}" class="btn-lucu btn-lihat"><i class="fas fa-eye"></i> Lihat</a>
                            </td>
                        `;
                        pesanTableBody.prepend(tr);
                    });

                    toggleDeleteButton();
                }

                lastCheck = Date.now();
            })
            .catch(err => console.error('Polling error:', err));
    }, 5000);
});

function toggleOtherReason(select, id) {
    const wrapper = document.getElementById('other_reason_wrapper_' + id);
    const textarea = document.getElementById('other_reason_' + id);
    const hiddenInput = document.getElementById('cancel_reason_' + id);

    if (select.value === 'Lainnya') {
        wrapper.style.display = 'block';
        textarea.setAttribute('required', 'required');
        hiddenInput.value = '';
    } else {
        wrapper.style.display = 'none';
        textarea.removeAttribute('required');
        hiddenInput.value = select.value;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.cancel-form').forEach(form => {
        form.addEventListener('submit', e => {
            const select = form.querySelector('select[name="cancel_reason_select"]');
            const textarea = form.querySelector('textarea[name="cancel_reason_other"]');
            const hiddenInput = form.querySelector('input[name="cancel_reason"]');

            if (select.value === 'Lainnya') {
                if (!textarea.value.trim()) {
                    alert('Mohon jelaskan alasan pembatalan.');
                    e.preventDefault();
                } else {
                    hiddenInput.value = textarea.value.trim();
                }
            } else {
                hiddenInput.value = select.value;
            }
        });
    });
});
</script>
@endpush

@push('styles')
<style>
    /* Ukuran teks tabel lebih kecil */
    .table {
        font-size: 12px;
    }

    .table th,
    .table td {
        padding: 6px 8px;
        vertical-align: middle;
        white-space: nowrap;
    }

    /* Kolom alamat, produk, catatan diatur agar bisa wrap dan tidak terlalu lebar */
    .table td:nth-child(3), /* Alamat */
    .table td:nth-child(7), /* Produk */
    .table td:nth-child(8)  /* Catatan */
    {
        max-width: 160px;
        white-space: normal;
        word-break: break-word;
    }

   /* Tambahan agar tabel bisa di-scroll horizontal di mobile */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

@media (max-width: 576px) {
    /* Sembunyikan header tabel */
    table thead {
        display: none;
    }

    /* Baris jadi seperti card */
    table tbody tr {
        display: block;
        margin: 0.75rem 0;
        border: 1px solid #dee2e6;
        border-radius: 0.75rem;
        padding: 1rem 1rem;
        background-color: #f8f9fa;
    }

    /* Isi tiap kolom */
    table tbody td {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 8px 0;
        font-size: 15px;
        white-space: normal;
        word-break: break-word;
    }

    /* Label tiap kolom */
    table tbody td::before {
        content: attr(data-label);
        font-weight: 700;
        flex-basis: 45%;
        margin-right: 1rem;
        font-size: 15px;
        color: #222;
    }

    /* Tombol dan form lebih besar */
    .btn, .form-select, .form-control {
        font-size: 14px;
        padding: 8px 10px;
    }

    /* Batasi max lebar agar tidak mepet */
    .table-responsive {
        padding-left: 8px;
        padding-right: 8px;
    }

    td[style*="min-width"] {
        min-width: auto !important;
    }
}
</style>
@endpush

