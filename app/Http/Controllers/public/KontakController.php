<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pesan; // Mengimpor model Pesan
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        return view('public.kontak'); // Pastikan nama view sesuai dengan file di resources/views
    }

    public function kirim(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Simpan data ke dalam database menggunakan model Pesan
        $pesan = new Pesan();
        $pesan->name = $validatedData['name'];
        $pesan->email = $validatedData['email'];
        $pesan->message = $validatedData['message'];
        $pesan->is_read = 0; // Set status sebagai belum dibaca
        $pesan->created_at = now();
        $pesan->updated_at = now();
        $pesan->save();

        // Kirimkan pesan sukses
        return redirect()->back()->with('success', 'Pesan Anda telah berhasil dikirim.');
    }
}
