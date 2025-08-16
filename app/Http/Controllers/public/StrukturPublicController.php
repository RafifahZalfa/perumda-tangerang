<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Struktur;

class StrukturPublicController extends Controller
{
    public function index()
    {
        $data = Struktur::all();
        return view('public.struktur.index', compact('data'));
    }
}
