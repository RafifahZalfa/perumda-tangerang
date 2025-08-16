<?php

namespace App\Http\Controllers\Admin;

use App\Models\Satuan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SatuanController extends Controller
{
    // Menampilkan halaman daftar satuan
    public function index()
    {
        $satuans = Satuan::all();
        return view('admin.satuan.index', compact('satuans'));
    }

    // Menampilkan form untuk menambah satuan baru
    public function create()
    {
        return view('admin.satuan.create');
    }

    // Menyimpan satuan baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:255|unique:satuans',
        ]);

        Satuan::create($request->all());

        return redirect()->route('admin.satuan.index')->with('success', 'Satuan berhasil ditambahkan.');
    }

    // Menampilkan form untuk mengedit satuan
    public function edit(Satuan $satuan)
    {
        return view('admin.satuan.edit', compact('satuan'));
    }

    // Mengupdate data satuan
    public function update(Request $request, Satuan $satuan)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:255|unique:satuans,nama_satuan,' . $satuan->id,
        ]);

        $satuan->update($request->all());

        return redirect()->route('admin.satuan.index')->with('success', 'Satuan berhasil diupdate.');
    }

    // Bulk delete satuan
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json(['message' => 'Tidak ada data yang dipilih.'], 400);
        }

        Satuan::whereIn('id', $ids)->delete();

        return response()->json(['message' => 'Data berhasil dihapus'], 200);
    }
}
