<?php

namespace App\Http\Controllers\Admin;

use App\Models\HargaAkomodasi;
use App\Models\Kategori;
use App\Models\Pasar;
use App\Models\Satuan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HargaAkomodasiController extends Controller
{
    // Menampilkan halaman admin yang berisi daftar harga akomodasi
  public function index(Request $request)
{
    // Ambil data untuk dropdown filter
    $kategoris = Kategori::all();
    $pasars = Pasar::all();
    $satuans = Satuan::all();

    // Query awal dengan relasi eager loading
    $query = HargaAkomodasi::with(['kategori', 'pasar', 'satuan']);

    // Filter kategori
    if ($request->filled('kategori_id')) {
        $query->where('kategori_id', $request->kategori_id);
    }

    // Filter pasar
    if ($request->filled('pasar_id')) {
        $query->where('pasar_id', $request->pasar_id);
    }

    // Filter satuan
    if ($request->filled('satuan_id')) {
        $query->where('satuan_id', $request->satuan_id);
    }

    // Filter bulan dan tahun (jika pakai <input type="month">)
    if ($request->filled('bulan')) {
        if (preg_match('/^\d{4}-\d{2}$/', $request->bulan)) {
            [$tahun, $bulan] = explode('-', $request->bulan);
            $query->whereYear('akomodasi_date', $tahun)
                  ->whereMonth('akomodasi_date', $bulan);
        } else {
            // Jika cuma angka bulan saja (1–12)
            $query->whereMonth('akomodasi_date', $request->bulan);
        }
    }

    // Filter tahun saja jika disediakan
    if ($request->filled('tahun')) {
        $query->whereYear('akomodasi_date', $request->tahun);
    }

    // Ambil hasil akhir, bisa pakai pagination kalau data besar
  $harga_akomodasis = $query->orderByDesc('created_at')->paginate(100);

    // Kirim semua data ke view
    return view('admin.harga_akomodasi.index', [
        'harga_akomodasis' => $harga_akomodasis,
        'kategoris' => $kategoris,
        'pasars' => $pasars,
        'satuans' => $satuans,
        'filter' => [
            'kategori_id' => $request->kategori_id,
            'pasar_id' => $request->pasar_id,
            'satuan_id' => $request->satuan_id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
        ],
    ]);
}


    // Menampilkan form untuk menambah harga akomodasi
    public function create()
    {
        $kategoris = Kategori::all();
        $pasars = Pasar::all();
        $satuans = Satuan::all();

        return view('admin.harga_akomodasi.create', compact('kategoris', 'pasars', 'satuans'));
    }

    // Menyimpan data harga akomodasi
    public function store(Request $request)
    {
        $request->validate([
            'nama_akomodasi' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'kategori_id' => 'required|exists:kategoris,id',
            'pasar_id' => 'required|exists:pasars,id',
            'satuan_id' => 'required|exists:satuans,id',
            'akomodasi_date' => 'required|date',
        ]);

        // Cek apakah data sudah ada sebelumnya
        $exists = HargaAkomodasi::where('nama_akomodasi', $request->nama_akomodasi)
            ->where('kategori_id', $request->kategori_id)
            ->where('pasar_id', $request->pasar_id)
            ->where('akomodasi_date', $request->akomodasi_date)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Data sudah ada untuk tanggal tersebut.');
        }

        HargaAkomodasi::create($request->all());

        return redirect()->route('admin.harga_akomodasi.index')->with('success');
    }

    // Menampilkan form untuk mengedit harga akomodasi
    public function edit(HargaAkomodasi $hargaAkomodasi)
    {
        $kategoris = Kategori::all();
        $pasars = Pasar::all();
        $satuans = Satuan::all();

        return view('admin.harga_akomodasi.edit', compact('hargaAkomodasi', 'kategoris', 'pasars', 'satuans'));
    }

    // Mengupdate data harga akomodasi
    public function update(Request $request, HargaAkomodasi $hargaAkomodasi)
    {
        $request->validate([
            'nama_akomodasi' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'kategori_id' => 'required|exists:kategoris,id',
            'pasar_id' => 'required|exists:pasars,id',
            'satuan_id' => 'required|exists:satuans,id',
            'akomodasi_date' => 'required|date',
        ]);

        // Cek apakah update akan menyebabkan duplikasi
        $exists = HargaAkomodasi::where('nama_akomodasi', $request->nama_akomodasi)
            ->where('kategori_id', $request->kategori_id)
            ->where('pasar_id', $request->pasar_id)
            ->where('akomodasi_date', $request->akomodasi_date)
            ->where('id', '!=', $hargaAkomodasi->id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Perubahan ini menyebabkan duplikasi data.');
        }

        $hargaAkomodasi->update($request->all());

        return redirect()->route('admin.harga_akomodasi.index')->with('success');
    }

    // Menghapus harga akomodasi
    public function destroy(HargaAkomodasi $hargaAkomodasi)
    {
        $hargaAkomodasi->delete();

        return redirect()->route('admin.harga_akomodasi.index')->with('success');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        HargaAkomodasi::whereIn('id', $ids)->delete();

        return response()->json(['message'], 200);
    }

}
