<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasar; // Mengambil model Pasar jika diperlukan\Http\Request;
use App\Models\Transaction;

class AdminController extends Controller
{
    public function showDropdownToPublic()
    {
        $pasars = Pasar::all(); // Mengambil semua data pasar
        return view('public.dashboard', compact('pasars'));
    }

    public function viewTransactions()
    {
        $transactions = Transaction::all();
        return view('admin.transactions.index', compact('transactions'));
    }

    public function boot()
{
    Blade::if('activeRoute', function ($route) {
        return request()->routeIs($route);
    });
}
}
