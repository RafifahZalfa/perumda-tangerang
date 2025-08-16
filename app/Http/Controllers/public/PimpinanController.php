<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pimpinan;

class PimpinanController extends Controller
{
    public function index()
    {
        $pimpinans = Pimpinan::all(); // ambil data sekali saja
        return view('public.pimpinan', compact('pimpinans'));
    }
}
