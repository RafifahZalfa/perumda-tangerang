<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tupoksi;
use Illuminate\Http\Request;

class TupoksiController extends Controller
{
    public function index()
    {
        // Mengambil semua data Tupoksi dari database
        $tupoksis = Tupoksi::all();
        return view('admin.tupoksi.index', compact('tupoksis'));
    }

    public function create()
    {
        // Cek apakah sudah ada data Tupoksi di database
        $tupoksi = Tupoksi::first();  // Mengambil data Tupoksi pertama jika ada
        if ($tupoksi) {
            // Jika sudah ada data, tampilkan pesan error dan redirect ke halaman index
            return redirect()->route('admin.tupoksi.index')
                ->with('error', 'Hanya boleh ada satu data Tupoksi.');
        }

        // Jika belum ada, tampilkan form untuk menambah data Tupoksi baru
        return view('admin.tupoksi.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'judul_1' => 'required|string|max:255',
            'deskripsi_1' => 'required|string',
            'judul_2' => 'required|string|max:255',
            'deskripsi_2' => 'required|string',
            'foto_tupoksi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Hanya menerima satu file gambar
        ]);

        // Jika ada file foto yang di-upload
        if ($request->hasFile('foto_tupoksi')) {
            // Simpan foto ke folder 'uploads/tupoksi' di storage
            $validated['foto_tupoksi'] = $request->file('foto_tupoksi')->store('uploads/tupoksi', 'public');
        }

        // Menambahkan data Tupoksi baru ke database
        Tupoksi::create($validated);

        // Redirect ke halaman index dan beri pesan sukses
        return redirect()->route('admin.tupoksi.index')->with('success', 'Data Tupoksi berhasil ditambahkan');
    }

    public function edit(Tupoksi $tupoksi)
    {
        // Menampilkan form untuk mengedit data Tupoksi yang sudah ada
        return view('admin.tupoksi.edit', compact('tupoksi'));
    }

    public function update(Request $request, Tupoksi $tupoksi)
    {
        // Validasi input
        $validated = $request->validate([
            'judul_1' => 'required|string|max:255',
            'deskripsi_1' => 'required|string',
            'judul_2' => 'required|string|max:255',
            'deskripsi_2' => 'required|string',
            'foto_tupoksi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Hanya menerima satu file gambar
        ]);

        // Jika ada file foto yang di-upload
        if ($request->hasFile('foto_tupoksi')) {
            // Hapus foto lama jika ada
            if ($tupoksi->foto_tupoksi && file_exists(storage_path('app/public/' . $tupoksi->foto_tupoksi))) {
                unlink(storage_path('app/public/' . $tupoksi->foto_tupoksi));
            }

            // Simpan foto yang baru
            $validated['foto_tupoksi'] = $request->file('foto_tupoksi')->store('uploads/tupoksi', 'public');
        }

        // Update data Tupoksi di database
        $tupoksi->update($validated);

        // Redirect ke halaman index dan beri pesan sukses
        return redirect()->route('admin.tupoksi.index')->with('success', 'Data Tupoksi berhasil diperbarui');
    }
}
