<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Peraturan;

class PeraturanPublicController extends Controller
{
    public function index()
    {
        $peraturans = Peraturan::latest()->get();
        return view('public.peraturan.index', compact('peraturans'));
    }

    public function show(Peraturan $peraturan)
    {
        return view('public.peraturan.detail', compact('peraturan'));
    }
}
