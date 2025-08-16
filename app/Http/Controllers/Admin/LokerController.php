<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loker;
use Illuminate\Http\Request;

class LokerController extends Controller
{
    public function index()
    {
        $lokers = Loker::latest()->get();
        return view('admin.loker.index', compact('lokers'));
    }

    public function create()
    {
        return view('admin.loker.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'deskripsi' => 'required|string',
            'syarat' => 'required|string',
            'tanggal' => 'required|date',
            'cara_melamar' => 'required|string',
        ]);

        Loker::create($request->all());

        return redirect()->route('admin.loker.index')->with('success');
    }

    public function edit($id)
    {
        $loker = Loker::findOrFail($id);
        return view('admin.loker.edit', compact('loker'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string',
            'deskripsi' => 'required|string',
            'syarat' => 'required|string',
            'tanggal' => 'required|date',
            'cara_melamar' => 'required|string',
        ]);

        $loker = Loker::findOrFail($id);
        $loker->update($request->all());

        return redirect()->route('admin.loker.index')->with('success');
    }

    public function destroy($id)
    {
        $loker = Loker::findOrFail($id);
        $loker->delete();

        return redirect()->route('admin.loker.index')->with('success');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');

        if (!$ids || !is_array($ids)) {
            return response()->json(['message' => 'Tidak ada data yang dipilih'], 400);
        }

        Loker::whereIn('id', $ids)->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
