<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Loker;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LokerPublicController extends Controller
{
    public function index()
    {
        $lokers = Loker::latest()->get();
        return view('public.loker.index', compact('lokers'));
    }

    public function show($id)
    {
        $loker = Loker::findOrFail($id);
        return view('public.loker.detail', compact('loker'));
    }
}
