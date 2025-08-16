<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesanDireksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PesanDireksiController extends Controller
{
    public function index()
    {
        $pesanDireksis = PesanDireksi::all();
        return view('admin.pesan_direksi.index', compact('pesanDireksis'));
    }

    public function create()
    {
        if (PesanDireksi::count() >= 1) {
            return redirect()->route('admin.pesan_direksi.index')
                ->with('error', 'Hanya boleh ada satu data Direksi.');
        }

        return view('admin.pesan_direksi.create');
    }


    public function store(Request $request)
    {
        if (PesanDireksi::count() >= 1) {
            return redirect()->route('admin.pesan_direksi.index')
                ->with('error', 'Hanya boleh ada satu data Pesan Direksi.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isi' => 'required|string',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('images/pesan_direksi', 'public');
        }

        PesanDireksi::create([
            'nama' => $request->nama,
            'foto' => $fotoPath,
            'isi' => $request->isi,
        ]);

        return redirect()->route('admin.pesan_direksi.index')->with('success', 'Pesan Direksi berhasil ditambahkan.');
    }

    public function edit(PesanDireksi $pesanDireksi)
    {
        return view('admin.pesan_direksi.edit', compact('pesanDireksi'));
    }

    public function update(Request $request, PesanDireksi $pesanDireksi)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isi' => 'required|string',
        ]);

        $fotoPath = $pesanDireksi->foto;
        if ($request->hasFile('foto')) {
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('images/pesan_direksi', 'public');
        }

        $pesanDireksi->update([
            'nama' => $request->nama,
            'foto' => $fotoPath,
            'isi' => $request->isi,
        ]);

        return redirect()->route('admin.pesan_direksi.index')->with('success', 'Pesan Direksi berhasil diperbarui.');
    }

    public function destroy(PesanDireksi $pesanDireksi)
    {
        if ($pesanDireksi->foto && Storage::disk('public')->exists($pesanDireksi->foto)) {
            Storage::disk('public')->delete($pesanDireksi->foto);
        }

        $pesanDireksi->delete();

        return redirect()->route('admin.pesan_direksi.index')->with('success', 'Pesan Direksi berhasil dihapus.');
    }
}
