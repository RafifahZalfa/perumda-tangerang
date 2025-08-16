<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PasarController extends Controller
{
    public function index()
    {
        $pasars = Pasar::all();
        return view('admin.pasar.index', compact('pasars'));
    }

    public function create()
    {
        return view('admin.pasar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pasar' => 'required|string|max:255',
            'lokasi' => 'required|string',
            'kelurahan' => 'nullable|string|max:100',
            'luas_lahan' => 'nullable|integer',
            'luas_bangunan' => 'nullable|integer',
            'status' => 'nullable|string|max:100',
            'pemilik' => 'nullable|string|max:100',
            'dikelola' => 'nullable|string|max:100',
            'jumlah_kios' => 'nullable|integer',
            'jumlah_los' => 'nullable|integer',
            'total_ruang_dagang' => 'nullable|integer',
            'jumlah_pkl_luar' => 'nullable|integer',
            'kapasitas' => 'required|integer',
            'deskripsi' => 'required|string|max:10000',
            'foto_pasar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_pasar')) {
            $path = $request->file('foto_pasar')->store('foto_pasar', 'public');
            $data['foto_pasar'] = $path;
        }

        Pasar::create($data);

        return redirect()->route('admin.pasar.index')->with('success', 'Data pasar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pasar = Pasar::findOrFail($id);
        return view('admin.pasar.edit', compact('pasar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pasar' => 'required|string|max:255',
            'lokasi' => 'required|string',
            'kelurahan' => 'nullable|string|max:100',
            'luas_lahan' => 'nullable|integer',
            'luas_bangunan' => 'nullable|integer',
            'status' => 'nullable|string|max:100',
            'pemilik' => 'nullable|string|max:100',
            'dikelola' => 'nullable|string|max:100',
            'jumlah_kios' => 'nullable|integer',
            'jumlah_los' => 'nullable|integer',
            'total_ruang_dagang' => 'nullable|integer',
            'jumlah_pkl_luar' => 'nullable|integer',
            'kapasitas' => 'required|integer',
            'deskripsi' => 'required|string|max:10000',
            'foto_pasar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $pasar = Pasar::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto_pasar')) {
            if ($pasar->foto_pasar && Storage::disk('public')->exists($pasar->foto_pasar)) {
                Storage::disk('public')->delete($pasar->foto_pasar);
            }
            $path = $request->file('foto_pasar')->store('foto_pasar', 'public');
            $data['foto_pasar'] = $path;
        }

        $pasar->update($data);

        return redirect()->route('admin.pasar.index')->with('success', 'Data pasar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pasar = Pasar::findOrFail($id);

        if ($pasar->foto_pasar && Storage::disk('public')->exists($pasar->foto_pasar)) {
            Storage::disk('public')->delete($pasar->foto_pasar);
        }

        $pasar->delete();

        return redirect()->route('admin.pasar.index')->with('success', 'Data pasar berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');

        if ($ids) {
            Pasar::whereIn('id', $ids)->delete();
            return response()->json(['message' => 'Data pasar berhasil dihapus'], 200);
        }

        return response()->json(['message' => 'Tidak ada pasar yang dipilih'], 400);
    }

    public function show($pasarName)
    {
        $pasar = Pasar::where('nama_pasar', str_replace('-', ' ', $pasarName))->first();

        if (!$pasar) {
            abort(404);
        }

        return view('pasar.show', compact('pasar'));
    }
}
