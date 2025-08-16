<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pasar;
use App\Models\HargaAkomodasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PasarController extends Controller
{
    public function index()
    {
        $pasars = Pasar::all();
        return view('public.dashboard', compact('pasars'));
    }

    public function show($id)
    {
        $pasar = Pasar::findOrFail($id);
        return view('public.pasar.show', compact('pasar'));
    }

    public function detailKategori($id_kategori, Request $request)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        $pasars = Pasar::all();
        $pasarId = $request->get('pasar_id');

        $hargaHariIni = HargaAkomodasi::where('kategori_id', $id_kategori)
            ->when($pasarId, fn ($query) => $query->where('pasar_id', $pasarId))
            ->get();

        return view('public.pangan.detail', compact('kategori', 'hargaHariIni', 'pasars'));
    }

    public function update(Request $request, Pasar $pasar)
    {
        $validated = $request->validate([
            'nama_pasar' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kelurahan' => 'nullable|string|max:255',
            'luas_lahan' => 'nullable|numeric',
            'luas_bangunan' => 'nullable|numeric',
            'status' => 'nullable|string',
            'pemilik' => 'nullable|string',
            'dikelola' => 'nullable|string',
            'jumlah_kios' => 'nullable|integer',
            'jumlah_los' => 'nullable|integer',
            'total_ruang_dagang' => 'nullable|integer',
            'jumlah_pkl_luar' => 'nullable|integer',
            'kapasitas' => 'nullable|integer',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'deskripsi' => 'nullable|string', // sudah dibuat opsional
            'foto_pasar' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($request->hasFile('foto_pasar')) {
            if ($pasar->foto_pasar) {
                Storage::disk('public')->delete($pasar->foto_pasar);
            }
            $validated['foto_pasar'] = $request->file('foto_pasar')->store('foto_pasar', 'public');
        }

        $pasar->update($validated);

        return redirect()->route('admin.pasar.index')->with('success', 'Pasar berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasar' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kelurahan' => 'nullable|string|max:255',
            'luas_lahan' => 'nullable|numeric',
            'luas_bangunan' => 'nullable|numeric',
            'status' => 'nullable|string',
            'pemilik' => 'nullable|string',
            'dikelola' => 'nullable|string',
            'jumlah_kios' => 'nullable|integer',
            'jumlah_los' => 'nullable|integer',
            'total_ruang_dagang' => 'nullable|integer',
            'jumlah_pkl_luar' => 'nullable|integer',
            'kapasitas' => 'nullable|integer',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'foto_pasar' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($request->hasFile('foto_pasar')) {
            $validated['foto_pasar'] = $request->file('foto_pasar')->store('foto_pasar', 'public');
        }

        Pasar::create($validated);

        return redirect()->route('admin.pasar.index')->with('success', 'Pasar berhasil ditambahkan.');
    }
}
