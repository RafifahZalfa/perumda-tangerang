<?php

// app/Http/Controllers/PublicController.php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pasar;
use App\Models\HargaAkomodasi;
use App\Models\Berita;
use Carbon\Carbon;

class PublicController extends Controller
{

    public function dashboard()
    {
        return view('public.dashboard');
    }

    public function selayang()
    {
        return view('public.selayang_pandang');
    }

    public function pimpinan()
    {
        return view('public.pimpinan');
    }

    public function topoksi()
    {
        return view('public.topoksi');
    }

    public function struktur()
    {
        return view('public.struktur');
    }

    public function visi()
    {
        return view('public.visi');
    }

    public function peraturan()
    {
        return view('public.peraturan');
    }

    public function pesan()
    {
        return view('public.pesan');
    }


public function index()
{
    $today = Carbon::today();

    $bannerPath = public_path('uploads/images/banner.jpg');
    $bannerExists = file_exists($bannerPath);

    $kategoris = Kategori::select('id', 'slug', 'nama_kategori', 'foto_kategori')->get();
    $pasars = Pasar::all();
    $beritas = Berita::latest()->take(3)->get();

    // Ambil harga hari ini berdasarkan nama komoditas (akomodasi)
    $hargaHariIni = HargaAkomodasi::whereDate('akomodasi_date', $today)
        ->get()
        ->keyBy('nama_akomodasi');

    // Ambil harga sebelumnya berdasarkan nama komoditas
    $hargaSebelumnya = HargaAkomodasi::whereDate('akomodasi_date', '<', $today)
        ->orderBy('akomodasi_date', 'desc')
        ->get()
        ->groupBy('nama_akomodasi')
        ->map(fn ($items) => $items->first()->harga);

    return view('public.dashboard', [
        'kategoris'        => $kategoris,
        'pasars'           => $pasars,
        'beritas'          => $beritas,
        'hargaHariIni'     => $hargaHariIni,
        'hargaSebelumnya'  => $hargaSebelumnya
    ]);
}


    public function showKategori($kategoriId)
    {
        $kategoris = Kategori::findOrFail($kategoriId);
        $harga_akomodasis = HargaAkomodasi::where('kategori_id', $kategoriId)->get();

        return view('public.kategori', compact('kategoris', 'harga_akomodasis'));
    }

    public function showPasar($pasarId)
    {
        $pasars = Pasar::findOrFail($pasarId);
        $harga_akomodasis = HargaAkomodasi::where('pasar_id', $pasarId)->get();

        return view('public.pasar', compact('pasars', 'harga_akomodasis'));
    }

    public function showBerita()
    {
        $beritas = Berita::latest()->take(3)->get();  // Ambil 3 berita terbaru
        logger('Data berita: ', $beritas->toArray());

        return view('public.dashboard', compact('beritas'));
    }
    public function showDetailBerita($id)
    {
        $berita = Berita::findOrFail($id);

        return view('public.berita.detail', compact('berita'));
    }

    public function showPangan()
{
    $kategoris = Kategori::select('id', 'slug', 'nama_kategori', 'foto_kategori')->get();

    // Tambahkan debug
    ($kategoris);

    return view('public.dashboard', compact('kategoris'));
}

    

    public function showPasarDetail($id)
    {
        // Ambil data pasar berdasarkan ID
        $pasar = Pasar::findOrFail($id);

        return view('public.pasar.show', compact('pasars'));
    }

}

