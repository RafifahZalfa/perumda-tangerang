<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PesanDireksi;

class PesanDireksiController extends Controller
{
    public function index()
    {
        $pesanDireksi = PesanDireksi::first();
        return view('public.direksi', compact('pesanDireksi'));
    }
}
