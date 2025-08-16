<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pimpinan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PimpinanController extends Controller
{
    public function index()
    {
        $jabatans = Pimpinan::latest()->get();
        return view('admin.pimpinan.index', compact('jabatans'));
    }

    public function create()
    {
        return view('admin.pimpinan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'motivasi' => 'required',
            'foto' => 'nullable|image|max:2048',
        ]);

        $foto = $request->file('foto') ? $request->file('foto')->store('pimpinan', 'public') : null;

        Pimpinan::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'motivasi' => $request->motivasi,
            'foto' => $foto,
        ]);

        return redirect()->route('admin.pimpinan.index')->with('success', 'Data pimpinan berhasil ditambahkan.');
    }

    public function edit(Pimpinan $pimpinan)
    {
        return view('admin.pimpinan.edit', compact('pimpinan'));
    }

    public function update(Request $request, Pimpinan $pimpinan)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'motivasi' => 'required',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($pimpinan->foto) {
                Storage::delete('public/' . $pimpinan->foto);
            }
            $pimpinan->foto = $request->file('foto')->store('pimpinan', 'public');
        }

        $pimpinan->update([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'motivasi' => $request->motivasi,
            'foto' => $pimpinan->foto,
        ]);

        return redirect()->route('admin.pimpinan.index')->with('success', 'Data pimpinan berhasil diperbarui.');
    }

    public function destroy(Pimpinan $pimpinan)
    {
        if ($pimpinan->foto) {
            Storage::delete('public/' . $pimpinan->foto);
        }
        $pimpinan->delete();

        return back()->with('success', 'Data pimpinan berhasil dihapus.');
    }

    // Bulk delete method
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;

        if (!$ids) {
            return back()->with('error', 'Tidak ada data yang dipilih.');
        }

        $pimpinanToDelete = Pimpinan::whereIn('id', $ids)->get();

        foreach ($pimpinanToDelete as $pimpinan) {
            if ($pimpinan->foto) {
                Storage::delete('public/' . $pimpinan->foto);
            }
            $pimpinan->delete();
        }

        return back()->with('success', 'Data pimpinan berhasil dihapus secara massal.');
    }
}
