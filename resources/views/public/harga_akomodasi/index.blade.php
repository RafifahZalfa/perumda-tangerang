@extends('layouts.layout')

@include('partials.accessibility')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4 font-weight-bold">
        <strong>Harga Komoditas</strong>
        @if(request('pasar') && $pasars->firstWhere('id', request('pasar')))
            - <strong>{{ $pasars->firstWhere('id', request('pasar'))->nama_pasar }}</strong>
        @endif
    </h1>

    <style>
        table.table-bordered {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            font-size: 14px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        table.table-bordered thead th {
            background-color: #2e5a87;
            color: #fff;
            font-weight: 600;
            padding: 10px 12px;
            border-bottom: 2px solid #1f3d5a;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        table.table-bordered tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #dee2e6;
            text-align: center;
            vertical-align: middle;
            background-color: #fafafa;
            transition: background-color 0.3s ease;
        }

        table.table-bordered tbody tr:nth-child(odd) td {
            background-color: #f4f7fb;
        }

        table.table-bordered tbody tr:hover td {
            background-color: #d6e5fa;
            cursor: default;
        }

        table.table-bordered tbody td:first-child {
            font-weight: 600;
            color: #2e5a87;
        }

        table.table-bordered tbody td:nth-child(2) {
            text-align: left;
            padding-left: 15px;
            font-weight: 500;
            color: #333;
        }

        table.table-bordered tbody td:nth-child(3) {
            font-style: italic;
            color: #555;
        }

        .table-responsive {
            overflow-x: auto;
            border-radius: 8px;
        }

        .card-header {
            background-color: #2e5a87;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .btn-primary {
            background-color: #2e5a87;
            border-color: #2e5a87;
            font-weight: 600;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: #24456b;
            border-color: #24456b;
        }

        @media (max-width: 768px) {
            form.mx-auto {
                display: block;
                float: none;
            }
        }
    </style>

    <div class="row flex-column flex-md-row justify-content-center justify-content-md-start">
        <!-- Filter Komoditas -->
        <div class="col-12 col-md-3 mb-4">
            <form method="GET" action="{{ route('public.harga_akomodasi.index') }}" class="mx-auto" style="max-width: 400px;">
                <div class="card shadow rounded">
                    <div class="card-header text-center">
                        <strong>Filter Komoditas</strong>
                    </div>
                    <div class="card-body text-start">
                        <div class="form-group mb-2">
                            <label for="pasar">Pasar</label>
                            <select name="pasar" id="pasar" class="form-control">
                                <option value="">Semua Pasar</option>
                                @foreach($pasars as $pasar)
                                    <option value="{{ $pasar->id }}" {{ request('pasar') == $pasar->id ? 'selected' : '' }}>
                                        {{ $pasar->nama_pasar }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label for="kategori">Kategori</label>
                            <select name="kategori" id="kategori" class="form-control">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label for="bulan">Bulan</label>
                            <select name="bulan" id="bulan" class="form-control">
                                <option value="">Bulan</option>
                                @php
                                    $bulanIndonesia = [
                                        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                                    ];
                                @endphp
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                        {{ $bulanIndonesia[$i] }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label for="tahun">Tahun</label>
                            <input type="number" name="tahun" id="tahun" class="form-control" value="{{ request('tahun', date('Y')) }}">
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <button type="submit" class="btn btn-primary w-100">Submit</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabel Komoditas -->
        <div class="col-12 col-md-9">
            <div class="table-responsive shadow rounded p-3 bg-white">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Komoditas</th>
                            <th rowspan="2">Satuan</th>
                            <th colspan="31">Harga Harian - Bulan
                                {{ strtoupper($bulanIndonesia[(int) request('bulan', date('m'))]) }}
                                {{ request('tahun', date('Y')) }}</th>
                        </tr>
                        <tr>
                            @for ($i = 1; $i <= 31; $i++)
                                <th>{{ $i }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $sortedData = $harga_akomodasis->sortByDesc('akomodasi_date');
                            $groupedData = $sortedData->groupBy('nama_akomodasi')->map(function ($items) {
                                return $items->mapWithKeys(function ($item) {
                                    return [\Carbon\Carbon::parse($item->akomodasi_date)->format('Y-m-d') => $item];
                                });
                            });
                            $groupedData = $groupedData->sortByDesc(function ($items) {
                                return $items->keys()->max();
                            });
                        @endphp

                        @foreach ($groupedData as $akomodasi => $items)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $akomodasi }}</td>
                                <td>{{ $items->first()->satuan->nama_satuan }}</td>
                                @for ($i = 1; $i <= 31; $i++)
                                    @php
                                        $tanggal = sprintf('%04d-%02d-%02d', request('tahun', date('Y')), request('bulan', date('m')), $i);
                                        $hargaHarian = $items->get($tanggal);
                                    @endphp
                                    <td>
                                        {{ $hargaHarian ? number_format($hargaHarian->harga, 0, ',', '.') : '-' }}
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
