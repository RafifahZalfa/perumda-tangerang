<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SelayangPandang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SelayangPandangController extends Controller
{
    // Menampilkan halaman Selayang Pandang untuk Admin
    public function index()
    {
        $selayangPandang = SelayangPandang::all(); // Ambil semua data dari database
        return view('admin.selayang_pandang.index', compact('selayangPandang'));
    }

    // Menampilkan halaman Create Selayang Pandang untuk Admin
    public function create()
    {
        if (SelayangPandang::count() > 0) {
            return redirect()->route('admin.selayang_pandang.index')
                ->with('error', 'Hanya boleh ada satu data Selayang Pandang.');
        }

        return view('admin.selayang_pandang.create');
    }

    // Admin: Proses menyimpan data
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'judul_1' => 'required|string|max:255',
            'deskripsi_1' => 'required|string',
            'judul_2' => 'required|string|max:255',
            'deskripsi_2' => 'required|string',
            'foto_selayang' => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // 5MB
        ]);

        // Simpan foto jika diupload
        if ($request->hasFile('foto_selayang')) {
            $validated['foto_selayang'] = $request->file('foto_selayang')
                ->store('uploads/selayang_pandang', 'public');
        }

        // Simpan data ke database
        SelayangPandang::create($validated);

        return redirect()->route('admin.selayang_pandang.index')
            ->with('success', 'Data Selayang Pandang berhasil ditambahkan.');
    }

    // Menampilkan halaman Edit
    public function edit(SelayangPandang $selayangPandang)
    {
        return view('admin.selayang_pandang.edit', compact('selayangPandang'));
    }

    // Admin: Proses update data
    public function update(Request $request, SelayangPandang $selayangPandang)
    {
        // Validasi input
        $validated = $request->validate([
            'judul_1' => 'required|string|max:255',
            'deskripsi_1' => 'required|string',
            'judul_2' => 'required|string|max:255',
            'deskripsi_2' => 'required|string',
            'foto_selayang' => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // 5MB
        ]);

        // Hapus dan ganti foto jika diupload
        if ($request->hasFile('foto_selayang')) {
            // Hapus foto lama jika ada
            if ($selayangPandang->foto_selayang && Storage::disk('public')->exists($selayangPandang->foto_selayang)) {
                Storage::disk('public')->delete($selayangPandang->foto_selayang);
            }

            // Simpan foto baru
            $validated['foto_selayang'] = $request->file('foto_selayang')
                ->store('uploads/selayang_pandang', 'public');
        }

        // Update data
        $selayangPandang->update($validated);

        return redirect()->route('admin.selayang_pandang.index')
            ->with('success', 'Data berhasil diperbarui');
    }
}
