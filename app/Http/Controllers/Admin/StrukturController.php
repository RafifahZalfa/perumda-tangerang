<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Struktur;

class StrukturController extends Controller
{
    public function index()
    {
        $data = Struktur::all();
        return view('admin.struktur.index', compact('data'));
    }

    public function create()
    {
        if (Struktur::count() > 0) {
            return redirect()->route('admin.struktur.index')->with('error', 'Hanya boleh ada satu data Struktur Organisasi.');
        }

        return view('Admin.struktur.create');
    }

    public function store(Request $request)
    {
      
        if (Struktur::count() > 0) {
            return redirect()->route('admin.struktur.index')->with('error', 'Hanya boleh ada satu data Struktur Organisasi.');
        }

        $request->validate([
            'judul' => 'required',
            'foto' => 'required|image',
            'deskripsi' => 'required',
        ]);

        $foto = $request->file('foto')->store('struktur', 'public');

        Struktur::create([
            'judul' => $request->judul,
            'foto' => $foto,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.struktur.index')->with('success', 'Data berhasil disimpan.');
    }

    public function edit(Struktur $struktur)
    {
        return view('admin.struktur.edit', compact('struktur'));
    }

    public function update(Request $request, Struktur $struktur)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
        ]);

        if ($request->hasFile('foto')) {
        
            if ($struktur->foto && file_exists(public_path('storage/' . $struktur->foto))) {
                unlink(public_path('storage/' . $struktur->foto));
            }

            $foto = $request->file('foto')->store('struktur', 'public');
            $struktur->foto = $foto;
        }

        
        $struktur->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.struktur.index')->with('success', 'Data berhasil diupdate.');
    }

    public function destroy(Struktur $struktur)
    {
        
        if ($struktur->foto && file_exists(public_path('storage/' . $struktur->foto))) {
            unlink(public_path('storage/' . $struktur->foto));
        }

        
        $struktur->delete();
        return redirect()->route('admin.struktur.index')->with('success', 'Data berhasil dihapus.');
    }
}
