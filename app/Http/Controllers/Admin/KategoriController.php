<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'foto_kategori' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $path = $request->file('foto_kategori')->store('kategori', 'public');
        $slug = Str::slug($request->nama_kategori);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'foto_kategori' => $path,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.kategori.index')->with('success');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'foto_kategori' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'nama_kategori' => $request->nama_kategori,
        ];

        if ($request->hasFile('foto_kategori')) {
            if ($kategori->foto_kategori) {
                Storage::disk('public')->delete($kategori->foto_kategori);
            }
            $data['foto_kategori'] = $request->file('foto_kategori')->store('kategori', 'public');
        }

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')->with('success');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');

        if (!is_array($ids)) {
            return response()->json(['message' => 'Data tidak valid.'], 400);
        }

        $kategori = Kategori::whereIn('id', $ids)->get();

        foreach ($kategori as $item) {
            if ($item->foto_kategori && Storage::disk('public')->exists($item->foto_kategori)) {
                Storage::disk('public')->delete($item->foto_kategori);
            }
            $item->delete();
        }

        return response()->json(['message'], 200);
    }
}
