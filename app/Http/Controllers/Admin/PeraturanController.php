<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peraturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PeraturanController extends Controller
{
    public function index()
    {
        $peraturans = Peraturan::latest()->get();
        return view('admin.peraturan.index', compact('peraturans'));
    }

    public function create()
    {
        return view('admin.peraturan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'tanggal' => 'required|date',
            'pdf' => 'required|mimes:pdf|max:2048',
        ]);

        $path = $request->file('pdf')->store('peraturan', 'public');
        $validated['pdf_path'] = $path;

        Peraturan::create($validated);
        return redirect()->route('admin.peraturan.index');
    }

    public function edit(Peraturan $peraturan)
    {
        return view('admin.peraturan.edit', compact('peraturan'));
    }

    public function update(Request $request, Peraturan $peraturan)
    {
        $validated = $request->validate([
            'judul' => 'required|string',
            'tanggal' => 'required|date',
            'pdf' => 'nullable|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('pdf')) {
            Storage::disk('public')->delete($peraturan->pdf_path);
            $validated['pdf_path'] = $request->file('pdf')->store('peraturan', 'public');
        }

        $peraturan->update($validated);
        return redirect()->route('admin.peraturan.index');
    }

    public function destroy(Peraturan $peraturan)
    {
        Storage::disk('public')->delete($peraturan->pdf_path);
        $peraturan->delete();
        return back();
    }
}

