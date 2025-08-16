<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galeri;
use App\Models\AlbumPhoto;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    /**
     * Menampilkan semua galeri dengan galeri terbaru di atas.
     */
    public function index()
    {
        $galeris = Galeri::with('album_photos')
            ->orderBy('created_at', 'desc') // urutkan berdasarkan waktu terbaru
            ->get();

        return view('admin.galeri.index', compact('galeris'));
    }

    /**
     * Menampilkan form untuk tambah galeri.
     */
    public function create()
    {
        return view('admin.galeri.create');
    }

    /**
     * Menyimpan data galeri baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
            'foto_sampul' => 'required|image',
            'foto_album.*' => 'image|nullable',
        ]);

        $fotoSampul = $request->file('foto_sampul')->store('galeri/sampul', 'public');

        $galeri = Galeri::create([
            'deskripsi' => $request->deskripsi,
            'foto_sampul' => $fotoSampul,
        ]);

        if ($request->hasFile('foto_album')) {
            foreach ($request->file('foto_album') as $foto) {
                $path = $foto->store('galeri/album', 'public');
                AlbumPhoto::create([
                    'galeri_id' => $galeri->id,
                    'foto' => $path,
                ]);
            }
        }

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit galeri.
     */
    public function edit($id)
    {
        $galeri = Galeri::with('album_photos')->findOrFail($id);
        return view('admin.galeri.edit', compact('galeri'));
    }

    /**
     * Memperbarui data galeri yang ada.
     */
    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $request->validate([
            'deskripsi' => 'required|string',
            'foto_sampul' => 'image|nullable',
            'foto_album.*' => 'image|nullable',
        ]);

        if ($request->hasFile('foto_sampul')) {
            Storage::disk('public')->delete($galeri->foto_sampul);
            $galeri->foto_sampul = $request->file('foto_sampul')->store('galeri/sampul', 'public');
        }

        $galeri->deskripsi = $request->deskripsi;
        $galeri->save();

        if ($request->hasFile('foto_album')) {
            foreach ($request->file('foto_album') as $foto) {
                $path = $foto->store('galeri/album', 'public');
                AlbumPhoto::create([
                    'galeri_id' => $galeri->id,
                    'foto' => $path,
                ]);
            }
        }

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil diupdate.');
    }

    /**
     * Menghapus galeri beserta semua foto albumnya.
     */
    public function destroy($id)
    {
        $galeri = Galeri::with('album_photos')->findOrFail($id);

        // Hapus foto sampul
        Storage::disk('public')->delete($galeri->foto_sampul);

        // Hapus semua foto album
        foreach ($galeri->album_photos as $foto) {
            Storage::disk('public')->delete($foto->foto);
            $foto->delete();
        }

        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil dihapus.');
    }

    /**
     * Menghapus satu foto dari album galeri.
     */
    public function destroyAlbumPhoto($id)
    {
        $foto = AlbumPhoto::findOrFail($id);
        Storage::disk('public')->delete($foto->foto);
        $foto->delete();

        return redirect()->back()->with('success', 'Foto album berhasil dihapus.');
    }
}
