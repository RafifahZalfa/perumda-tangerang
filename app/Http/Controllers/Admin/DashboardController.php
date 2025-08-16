<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesan;
use App\Models\Pasar;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\Product;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'unreadMessagesCount' => Pesan::where('is_read', 'unread')->count(),
            'totalPasar' => Pasar::count(),
            'totalKategori' => Kategori::count(),
            'totalSatuan' => Satuan::count(),
            'totalProduk' => Product::count(),
            'totalTransaksi' => Transaction::count(),
        ]);
    }
}
