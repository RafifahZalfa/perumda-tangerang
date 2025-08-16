<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisiMisi;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    // Menampilkan halaman index Visi & Misi untuk Admin
    public function index()
    {
        $visiMisi = VisiMisi::all(); // Ambil semua data dari database
        return view('admin.visi_misi.index', compact('visiMisi'));
    }

    // Menampilkan halaman Create Visi & Misi untuk Admin
    public function create()
    {
        // Cek jika sudah ada data di database
        if (VisiMisi::count() > 0) {
            return redirect()->route('admin.visi_misi.index')->with('error', 'Hanya boleh ada satu data Visi & Misi.');
        }

        return view('admin.visi_misi.create');
    }

    // Admin: Proses menyimpan data
    public function store(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'judul_1' => 'required|string|max:255',
            'deskripsi_1' => 'required|string',
            'judul_2' => 'required|string|max:255',
            'deskripsi_2' => 'required|string',
            'foto_visimisi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',  // Validasi gambar
        ]);

        // Cek apakah ada file foto yang diupload dan simpan jika ada
        if ($request->hasFile('foto_visimisi')) {
            // Simpan foto baru
            $validated['foto_visimisi'] = $request->file('foto_visimisi')->store('uploads/visi_misi', 'public');
        }

        // Menyimpan data ke dalam database
        VisiMisi::create($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.visi_misi.index')->with('success', 'Data Visi & Misi berhasil ditambahkan.');
    }

    // Menampilkan halaman Edit Visi & Misi untuk Admin
    public function edit(VisiMisi $visiMisi)
    {
        return view('admin.visi_misi.edit', compact('visiMisi'));
    }

    // Admin: Proses update data
    public function update(Request $request, VisiMisi $visiMisi)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'judul_1' => 'required|string|max:255',
            'deskripsi_1' => 'required|string',
            'judul_2' => 'required|string|max:255',
            'deskripsi_2' => 'required|string',
            'foto_visimisi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',  // Validasi gambar
        ]);

        // Cek apakah ada file foto yang diupload dan simpan jika ada
        if ($request->hasFile('foto_visimisi')) {
            // Hapus foto lama jika ada
            if ($visiMisi->foto_visimisi && file_exists(storage_path('app/public/' . $visiMisi->foto_visimisi))) {
                unlink(storage_path('app/public/' . $visiMisi->foto_visimisi)); // Hapus foto lama
            }

            // Simpan foto baru
            $validated['foto_visimisi'] = $request->file('foto_visimisi')->store('uploads/visi_misi', 'public');
        }

        // Update data yang sudah ada
        $visiMisi->update($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.visi_misi.index')->with('success', 'Data berhasil diperbarui');
    }
}
