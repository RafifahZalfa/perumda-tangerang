<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SelayangPandang;

class SelayangPandangPublicController extends Controller
{
    public function index()
    {
        $selayang_pandang = SelayangPandang::all();
        return view('public.selayang_pandang', compact('selayang_pandang'));
    }
    
}
