<?php 

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * Tampilkan daftar kegiatan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $kegiatan = Kegiatan::all(); // Mengambil semua data kegiatan
        return view('public.Kegiatan.index', compact('kegiatan')); // Mengarahkan ke view 'public/Kegiatan/index'
    }

    /**
     * Tampilkan detail kegiatan berdasarkan ID.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function detail($id)
    {
        $kegiatan = Kegiatan::findOrFail($id); // Mengambil detail kegiatan berdasarkan ID
        return view('public.Kegiatan.detail', compact('kegiatan')); // Mengarahkan ke view 'public/Kegiatan/detail'
    }
}