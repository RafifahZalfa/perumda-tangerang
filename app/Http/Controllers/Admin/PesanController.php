<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Pesan;

class PesanController extends Controller
{
    
    public function create()
    {
        return view('pesan.create'); 
    }

    // Menyimpan pesan ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
    
        $pesan = new Pesan();
        $pesan->name = $request->name;
        $pesan->email = $request->email;
        $pesan->subject = $request->subject;
        $pesan->message = $request->message;
        $pesan->is_read = 0; // Set default status sebagai belum dibaca
    
        $pesan->save();
    
        return redirect()->back()->with('success', 'Pesan berhasil dikirim.');
    }
    
    // Menampilkan daftar pesan
    public function index()
    {
        $pesans = Pesan::all(); // Mengambil semua pesan dari database
        return view('admin.pesan.index', compact('pesans')); // Pastikan view ini ada
    }

    // Menampilkan detail pesan berdasarkan ID
    public function show($id)
    {
        $pesan = Pesan::findOrFail($id); // Mencari pesan berdasarkan ID
        
        // Tandai pesan sebagai dibaca saat dilihat
        $pesan->is_read = true;
        $pesan->save();

        return view('admin.pesan.show', compact('pesan')); // Pastikan view ini ada
    }

    // Menghapus pesan berdasarkan ID
    public function destroy($id)
    {
        $pesan = Pesan::findOrFail($id); // Mencari pesan berdasarkan ID
        $pesan->delete(); // Menghapus pesan

        return redirect()->route('admin.pesan.index')->with('success', 'Pesan berhasil dihapus!'); // Redirect kembali ke daftar pesan
    }

    public function dashboard()
    {
        // Mengambil jumlah pesan yang belum dibaca
        $unreadMessagesCount = Pesan::where('is_read', 0)->count();
        return view('admin.sidebar', compact('unreadMessagesCount'));
    }

  public function bulkDelete(Request $request)
{
    $ids = $request->input('ids');
    
    if (empty($ids) || !is_array($ids)) {
        return response()->json(['message' => 'Tidak ada pesan yang dipilih.'], 400);
    }

    Pesan::whereIn('id', $ids)->delete();

    return response()->json(['message' => 'Pesan berhasil dihapus.']);
}


public function checkNew(Request $request)
{
    $since = $request->query('since');
    $messages = Message::where('created_at', '>', Carbon::createFromTimestampMs($since))
                       ->orderBy('created_at', 'desc')
                       ->get();

    return response()->json(['newMessages' => $messages]);
}



}
