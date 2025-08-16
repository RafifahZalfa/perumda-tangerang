<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    // Method untuk mencatat pengunjung
    public function trackVisitor(Request $request)
    {
        // Mendapatkan alamat IP pengunjung
        $ipAddress = $request->ip();

        // Mendapatkan informasi user agent (browser)
        $userAgent = $request->header('User-Agent');

        // Menyimpan data pengunjung ke dalam database
        Visitor::create([
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        // Lanjutkan ke halaman public atau beranda
        return view('admin.dashboard'); // Ganti dengan view yang sesuai
    }

    // Method untuk menampilkan data pengunjung di admin
    public function showVisitors()
    {
        // Mengambil data pengunjung
        $visitors = Visitor::orderBy('created_at', 'desc')->paginate(10);

        // Menampilkan data di halaman admin
        return view('admin.visitors.index', compact('visitors'));
    }

    public function bulkDelete(Request $request)
    {
        $visitorIds = $request->input('ids');

        if ($visitorIds) {
            // Delete selected visitors
            Visitor::whereIn('id', $visitorIds)->delete();
            return response()->json(['success' => 'Selected visitors deleted successfully']);
        }

        return response()->json(['error' => 'No visitors selected']);
    }
}

