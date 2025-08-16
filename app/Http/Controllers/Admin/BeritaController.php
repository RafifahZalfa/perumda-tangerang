<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    // Menampilkan semua berita
    public function index()
    {
        $beritas = Berita::all(); // Ambil semua data berita
        return view('admin.berita.index', compact('beritas')); // Kirim data ke view
    }

    // Halaman tambah berita
    public function create()
    {
        return view('admin.berita.create'); // Halaman untuk menambah berita
    }

    // Menyimpan berita baru
    public function store(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Simpan data berita ke dalam database
        $berita = new Berita();
        $berita->title = $validatedData['title'];
        $berita->content = $validatedData['content'];

        // Simpan gambar jika ada
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $berita->image = $imagePath;
        }

        $berita->save(); // Simpan data ke database

        // Redirect dengan pesan sukses
        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    // Halaman edit berita
    public function edit($id)
    {
        $berita = Berita::findOrFail($id); // Ambil data berita berdasarkan ID
        return view('admin.berita.edit', compact('berita')); // Kirim data ke view
    }

    // Mengupdate berita
    public function update(Request $request, $id)
    {
        // Validasi input
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string', // Ganti 'caption' dengan 'content'
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5000', // Validasi gambar
        ]);

        // Ambil data berita berdasarkan ID
        $berita = Berita::findOrFail($id);
        $berita->title = $validatedData['title'];
        $berita->content = $validatedData['content'];

        // Cek apakah ada gambar baru yang diupload
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($berita->image) {
                Storage::delete('public/' . $berita->image);
            }

            // Simpan gambar baru
            $imagePath = $request->file('image')->store('berita', 'public');
            $berita->image = $imagePath;
        }

        // Simpan perubahan ke database
        $berita->save();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diupdate');
    }

    // Menghapus berita
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        // Hapus gambar dari storage jika ada
        if ($berita->image) {
            Storage::delete('public/' . $berita->image);
        }

        // Hapus data berita dari database
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus');
    }

    public function bulkDelete(Request $request)
    {
        // Validasi input, pastikan ada berita yang dipilih
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:beritas,id',
        ]);

        // Hapus semua berita yang dipilih
        Berita::destroy($request->ids);

        // Redirect kembali dengan pesan sukses
        return response()->json(['success' => true]);
    }
}
