<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all(); // Ambil semua data event
        return view('admin.event.index', compact('events')); // Kirim data ke view
    }

    public function create()
    {
        return view('admin.event.create'); // Halaman untuk menambah event
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'location' => 'required|string|max:255',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validasi untuk gambar
        ]);

        // Menyimpan Event
        $event = new Event();
        $event->title = $request->title;
        $event->description = $request->description;
        $event->event_date = $request->event_date;
        $event->location = $request->location;

        // Menyimpan gambar jika ada
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('events', 'public');
            $event->image_path = $imagePath;
        }
        
        $event->save(); // Simpan event ke database

        return redirect()->route('admin.event.index')->with('success', 'Event berhasil ditambahkan');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id); // Ambil data event berdasarkan ID

        return view('admin.event.edit', compact('event')); // Kirim data ke view
    }

    public function update(Request $request, $id)
{
    $event = Event::findOrFail($id); // Ambil data event berdasarkan ID

    // Validasi input
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'event_date' => 'required|date',
        'location' => 'required|string|max:255',
        'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    // Update data event
    $event->title = $request->title;
    $event->description = $request->description;
    $event->event_date = $request->event_date;
    $event->location = $request->location;

    // Update gambar jika ada
    if ($request->hasFile('image_path')) { // Sesuaikan dengan nama input di form
        // Hapus gambar lama jika ada
        if ($event->image_path && Storage::disk('public')->exists($event->image_path)) {
            Storage::disk('public')->delete($event->image_path); // Hapus gambar lama
        }

        // Simpan gambar baru
        $path = $request->file('image_path')->store('events', 'public'); // Simpan ke folder 'events'
        $event->image_path = $path; // Simpan path baru di database
    }

    $event->save(); // Simpan perubahan ke database

    return redirect()->route('admin.event.index')->with('success', 'Event berhasil diupdate');
}


    public function destroy($id)
    {
        $event = Event::findOrFail($id); // Ambil data event berdasarkan ID

        // Hapus event dan gambar jika ada
        if ($event->image_path && Storage::disk('public')->exists($event->image_path)) {
            Storage::disk('public')->delete($event->image_path); // Hapus gambar
        }

        $event->delete(); // Hapus event

        return redirect()->route('admin.event.index')->with('success', 'Event berhasil dihapus');
    }

    public function bulkDelete(Request $request)
    {
        // Validasi input, pastikan ada event yang dipilih
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:events,id',
        ]);

        // Hapus semua event yang dipilih
        Event::destroy($request->ids);

        // Redirect kembali dengan pesan sukses
        return response()->json(['success' => true]);
    }
}
