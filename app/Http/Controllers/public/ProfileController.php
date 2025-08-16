<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{

    // app/Http/Controllers/User/ProfileController.php

public function indexAlamat()
{
    $user = auth()->user();
    return view('public.alamat.index', compact('user'));
}

    /**
     * Tampilkan form edit alamat pengguna.
     */
    public function editAlamat()
    {
        $user = auth()->user();
        return view('public.alamat.edit', compact('user'));
    }
    
// app/Http/Controllers/Public/ProfileController.php
public function updateAlamat(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100', // tambahkan validasi name jika digunakan
        'phone' => 'required|digits_between:10,13',
        'district' => 'required|string|max:50',
        'subdistrict' => 'required|string|max:50',
        'address_detail' => 'required|string|max:255',
    ]);

    $user = Auth::user();
    $user->update([
        'name' => $request->name, // pastikan ini disimpan jika diedit
        'phone' => $request->phone,
        'district' => $request->district,
        'subdistrict' => $request->subdistrict,
        'address_detail' => $request->address_detail,
    ]);

    return redirect()->route('public.alamat.index')->with('success', 'Alamat berhasil diperbarui.');
}

}
