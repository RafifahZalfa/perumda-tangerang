<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Galeri;

class GaleriPublicController extends Controller
{
    /**
     * Menampilkan daftar galeri publik dengan galeri terbaru di atas.
     */
    public function index()
    {
        // Ambil galeri terbaru dengan pagination
        $galeris = Galeri::orderBy('created_at', 'desc')->paginate(9);

        return view('public.galeri.index', compact('galeris'));
    }

    /**
     * Menampilkan detail galeri beserta foto-fotonya.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function detail($id)
    {
        // Ambil galeri berdasarkan ID dan relasi foto-foto album
        $galeri = Galeri::with('album_photos')->findOrFail($id);

        return view('public.galeri.detail', compact('galeri'));
    }
}
