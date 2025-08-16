<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BeritaController extends Controller
{
    /**
     * Menampilkan daftar semua berita
     */
    public function index()
    {
        $beritas = Berita::orderBy('created_at', 'desc')->paginate(6);
        return view('public.berita.index', compact('beritas'));
    }

    /**
     * Menampilkan detail berita berdasarkan slug
     */
    public function show($slug)
    {
        // Set bahasa & zona waktu untuk Carbon
        App::setLocale('id');
        Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');

        // Ambil berita berdasarkan slug
        $berita = Berita::where('slug', $slug)->firstOrFail();

        // Ambil 3 berita populer lain
        $beritaPopuler = Berita::where('id', '!=', $berita->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('public.berita.show', compact('berita', 'beritaPopuler'));
    }
}
