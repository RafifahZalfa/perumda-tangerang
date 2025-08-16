<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HargaAkomodasi;
use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Pasar;
use App\Models\Satuan;
use Illuminate\Support\Carbon;

class PublicHargaAkomodasiController extends Controller
{
    public function index(Request $request)
    {
        $pasars = Pasar::all();
        $kategoris = Kategori::all();
        $satuans = Satuan::all();

        $harga_akomodasis = HargaAkomodasi::with(['pasar', 'kategori', 'satuan'])
            ->when($request->pasar, fn($q) => $q->where('pasar_id', $request->pasar))
            ->when($request->kategori, fn($q) => $q->where('kategori_id', $request->kategori))
            ->when($request->bulan, fn($q) => $q->whereMonth('akomodasi_date', $request->bulan))
            ->when($request->tahun, fn($q) => $q->whereYear('akomodasi_date', $request->tahun))
            ->when($request->satuan, fn($q) => $q->where('satuan_id', $request->satuan))
            ->get();

        return view('public.harga_akomodasi.index', compact(
            'pasars', 'kategoris', 'satuans', 'harga_akomodasis', 'request'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'akomodasi_date' => 'required|date',
            'nama_akomodasi' => 'required|string',
            'pasar_id' => 'required|exists:pasars,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'satuan_id' => 'required|exists:satuans,id',
            'harga' => 'required|numeric|min:0',
        ]);

        $tanggal = Carbon::parse($request->akomodasi_date);

        // Cek apakah data sudah ada untuk nama_akomodasi yang sama di bulan yang sama
        $existing = HargaAkomodasi::where('nama_akomodasi', $request->nama_akomodasi)
            ->where('pasar_id', $request->pasar_id)
            ->where('kategori_id', $request->kategori_id)
            ->whereMonth('akomodasi_date', $tanggal->month)
            ->whereYear('akomodasi_date', $tanggal->year)
            ->whereDate('akomodasi_date', $tanggal->toDateString()) // Hari yang sama
            ->first();

        if ($existing) {
            // Update jika sudah ada
            $existing->update([
                'harga' => $request->harga,
                'satuan_id' => $request->satuan_id,
            ]);
        } else {
            // Buat baru jika belum ada
            HargaAkomodasi::create([
                'akomodasi_date' => $request->akomodasi_date,
                'nama_akomodasi' => $request->nama_akomodasi,
                'pasar_id' => $request->pasar_id,
                'kategori_id' => $request->kategori_id,
                'satuan_id' => $request->satuan_id,
                'harga' => $request->harga,
            ]);
        }

        return redirect()->back()->with('success', 'Data harga berhasil disimpan.');
    }
}
