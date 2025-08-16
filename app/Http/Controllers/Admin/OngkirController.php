<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ongkir;

class OngkirController extends Controller
{
    public function index()
    {
        $ongkir = Ongkir::first();
        return view('admin.ongkir.index', compact('ongkir'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'harga' => 'required|integer|min:0',
        ]);

        $ongkir = Ongkir::first();
        if (!$ongkir) {
            Ongkir::create(['harga' => $request->harga]);
        } else {
            $ongkir->update(['harga' => $request->harga]);
        }

        return back()->with('success', 'Ongkos kirim berhasil diperbarui.');
    }
}

