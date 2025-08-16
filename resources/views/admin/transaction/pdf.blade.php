<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Transaksi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        h4 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: normal;
            font-size: 13px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #999;
            padding: 6px 8px;
            vertical-align: top;
        }

        th {
            background: #f1f1f1;
            font-weight: bold;
            text-align: center;
            font-size: 12px;
        }

        td {
            font-size: 10px;
        }

        .produk-item {
            margin-bottom: 4px;
        }

        .total {
            font-weight: bold;
            color: #2c3e50;
        }
    </style>
</head>
<body>

    <!-- Judul utama -->
    <h2>Laporan Data Transaksi</h2>
    <!-- Subjudul sesuai permintaan -->
    <h4>Data Transaksi Belanja Perusahaan Umum Pasar Kota Tangerang</h4>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Pembayaran</th>
                <th>Produk & Harga</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $index => $transaction)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td>{{ $transaction->name }}</td>
                <td>{{ $transaction->address }}</td>
                <td>{{ $transaction->phone }}</td>
                <td align="center">{{ ucfirst($transaction->payment_method) }}</td>
                <td>
                    @php
                        $cart = json_decode($transaction->cart_data, true);
                    @endphp

                    @if(is_array($cart))
                        @foreach($cart as $item)
                            <div class="produk-item">
                                {{ $item['name'] ?? '-' }}<br>
                                {{ $item['quantity'] ?? 0 }} x Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }}
                            </div>
                        @endforeach
                    @else
                        <em>Data tidak tersedia</em>
                    @endif
                </td>
                <td class="total">Rp {{ number_format($transaction->total_price ?? 0, 0, ',', '.') }}</td>
                <td align="center">{{ $transaction->created_at->format('d-m-Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
