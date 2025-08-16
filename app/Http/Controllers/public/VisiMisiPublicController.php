<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VisiMisi;

class VisiMisiPublicController extends Controller
{
    public function index()
    {
        $visimisi = VisiMisi::all();
        return view('public.visi_misi', compact('visimisi'));
    }
}
