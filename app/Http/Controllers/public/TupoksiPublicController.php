<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Tupoksi;

class TupoksiPublicController extends Controller
{
    public function index()
    {
        $tupoksis = Tupoksi::all();
        return view('public.tupoksi', compact('tupoksis'));
    }
}
