<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Pasar;
use App\Models\HargaAkomodasi;
use Illuminate\Http\Request;

class PublicInfoPanganController extends Controller
{
    // Menampilkan daftar kategori pangan
    public function index()
    {
        // Ambil semua kategori dari tabel kategoris
        $kategoris = Kategori::select('id', 'nama_kategori', 'foto_kategori', 'slug')->get();

        // Debugging
        if ($kategoris->isEmpty()) {
            logger('Data kategori kosong');
        } else {
            logger('Data kategori ditemukan: ', $kategoris->toArray());
        }

        return view('public.dashboard', compact('kategoris'));
    }

    // Menampilkan detail kategori pangan berdasarkan slug
    public function showDetail(Request $request, $slug)
    {
        // Cari kategori berdasarkan slug
        $kategori = Kategori::where('slug', $slug)->first();

        // Cek jika kategori tidak ditemukan
        if (!$kategori) {
            return redirect()->route('public.pangan.index')->with('error', 'Kategori tidak ditemukan');
        }

        // Ambil daftar pasar untuk dropdown
        $pasars = Pasar::all();

        // Ambil ID pasar yang dipilih dari request (jika ada)
        $pasarId = $request->get('pasar_id');

        // Ambil harga akomodasi berdasarkan kategori dan filter pasar (jika ada)
        $hargaHariIni = HargaAkomodasi::where('kategori_id', $kategori->id)
            ->when($pasarId, function ($query, $pasarId) {
                return $query->where('pasar_id', $pasarId);
            })
            ->whereDate('created_at', now()->toDateString())
            ->get();

        // Ambil harga kemarin untuk perbandingan
        $hargaKemarin = HargaAkomodasi::where('kategori_id', $kategori->id)
            ->when($pasarId, function ($query, $pasarId) {
                return $query->where('pasar_id', $pasarId);
            })
            ->whereDate('created_at', now()->subDay()->toDateString())
            ->get();

        // Hitung perubahan harga untuk setiap item
        foreach ($hargaHariIni as $hariIni) {
            $kemarin = $hargaKemarin->firstWhere('nama_akomodasi', $hariIni->nama_akomodasi);

            if ($kemarin) {
                $hariIni->perubahan_harga = $hariIni->harga - $kemarin->harga;
                $hariIni->status_perubahan = $hariIni->perubahan_harga > 0 ? 'naik' : ($hariIni->perubahan_harga < 0 ? 'turun' : 'stabil');
            } else {
                $hariIni->perubahan_harga = 0;
                $hariIni->status_perubahan = 'stabil';
            }
        }

        // Kirim data ke view
        return view('public.pangan.detail', compact('kategori', 'hargaHariIni', 'pasars', 'pasarId'));
    }
}
