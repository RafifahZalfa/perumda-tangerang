<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatans = Jabatan::latest()->get();
        return view('admin.jabatan.index', compact('jabatans'));
    }

    public function create()
    {
        return view('admin.jabatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'motivasi' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama', 'jabatan', 'motivasi', 'tanggal_masuk']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('jabatan', 'public');
        }

        Jabatan::create($data);

        return redirect()->route('admin.jabatan.index')->with('success', 'Data jabatan berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('admin.jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'motivasi' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama', 'jabatan', 'motivasi', 'tanggal_masuk']);

        if ($request->hasFile('foto')) {
            if ($jabatan->foto && Storage::disk('public')->exists($jabatan->foto)) {
                Storage::disk('public')->delete($jabatan->foto);
            }
            $data['foto'] = $request->file('foto')->store('jabatan', 'public');
        }

        $jabatan->update($data);

        return redirect()->route('admin.jabatan.index')->with('success', 'Data jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        if ($jabatan->foto && Storage::disk('public')->exists($jabatan->foto)) {
            Storage::disk('public')->delete($jabatan->foto);
        }

        $jabatan->delete();

        return back()->with('success', 'Data jabatan berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');

        if (!$ids || !is_array($ids)) {
            return back()->with('error', 'Tidak ada data yang dipilih.');
        }

        $jabatans = Jabatan::whereIn('id', $ids)->get();

        foreach ($jabatans as $jabatan) {
            if ($jabatan->foto && Storage::disk('public')->exists($jabatan->foto)) {
                Storage::disk('public')->delete($jabatan->foto);
            }
            $jabatan->delete();
        }

        return back()->with('success', 'Data jabatan berhasil dihapus secara massal.');
    }
}
