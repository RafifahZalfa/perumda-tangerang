<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::orderBy('created_at', 'desc')->get();
        return view('admin.transaction.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('admin.transaction.show', compact('transaction'));
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('selected_ids', []);
        Transaction::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus.');
    }

    public function exportPdf()
    {
        $transactions = Transaction::latest()->get();
        $pdf = Pdf::loadView('admin.transaction.pdf', compact('transactions'));
        return $pdf->download('data-transaksi.pdf');
    }

    
}
