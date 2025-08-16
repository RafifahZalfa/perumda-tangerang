<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PanganController extends Controller
{
    // Fungsi untuk menambah kategori dengan slug otomatis
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'foto_kategori' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Membuat slug otomatis berdasarkan nama kategori
        $slug = Str::slug($request->nama_kategori, '-');

        // Menyimpan kategori baru
        $kategori = new Kategori();
        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->slug = $slug;

        // Jika ada gambar yang diupload
        if ($request->hasFile('foto_kategori')) {
            $foto = $request->file('foto_kategori');
            $fotoPath = $foto->store('kategori', 'public'); // Simpan gambar ke storage
            $kategori->foto_kategori = $fotoPath;
        }

        $kategori->save();

        return redirect()->route('admin.pangan.index')->with('success', 'Kategori berhasil ditambahkan.');
    }
    public function show($slug)
    {
        // Data kategori pangan
        $details = [
            'buah' => [
                'title' => 'Buah-buahan',
                'description' => 'Berbagai macam buah segar.',
                'image' => 'buah.jpg'
            ],
            'sayur' => [
                'title' => 'Sayur-mayur',
                'description' => 'Aneka sayuran hijau dan segar.',
                'image' => 'sayur.jpg'
            ],
            'ikan-daging' => [
                'title' => 'Daging & Ikan',
                'description' => 'Sumber protein dari daging dan ikan.',
                'image' => 'ikan-daging.jpg'
            ],
            'bumbu' => [
                'title' => 'Bumbu Dapur',
                'description' => 'Bumbu dapur yang wajib ada di setiap masakan.',
                'image' => 'bumbu.jpg'
            ],
            'sembako' => [
                'title' => 'Sembako',
                'description' => 'Kebutuhan sembako harian.',
                'image' => 'sembako.jpg'
            ],
        ];

        // Periksa apakah slug ada di data
        if (array_key_exists($slug, $details)) {
            return view('admin.pangan.detail', [
                'detail' => $details[$slug]
            ]);
        }

        // Jika slug tidak ditemukan, tampilkan halaman 404
        abort(404, 'Kategori tidak ditemukan.');
    }
}
