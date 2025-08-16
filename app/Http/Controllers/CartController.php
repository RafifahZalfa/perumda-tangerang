<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Shipping;
use Illuminate\Support\Str;
use App\Models\Shipment;
use App\Models\Ongkir;


class CartController extends Controller
{
    public function __construct()
{
    $this->middleware('auth');
}

    public function index()
    {
        $cart = session()->get('cart', []);
        $filteredCart = [];

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if (!$product) continue;

            $item['stock'] = $product->stock;
            $item['exists'] = true;
            $filteredCart[$id] = $item;
        }

        session()->put('cart', $filteredCart);
        return view('public.cart.index', ['cart' => $filteredCart]);
    }

public function add(Request $request, Product $product)
{
    $cart = session()->get('cart', []);

    if (isset($cart[$product->id])) {
        $cart[$product->id]['quantity']++;
    } else {
        $cart[$product->id] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'image' => $product->image,
        ];
    }

    session()->put('cart', $cart);

    // Return JSON response
    if ($request->expectsJson()) {
        return response()->json([
            'message' => 'Produk ditambahkan ke keranjang',
            'cartCount' => count($cart),
        ]);
    }

    return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang.');
}


    public function update(Request $request, $id)
{
    $cart = session()->get('cart', []);
    $action = $request->input('action');
    if (!isset($cart[$id])) {
        return response()->json(['success' => false], 404);
    }

    if ($action === 'increment') {
        $cart[$id]['quantity']++;
    } elseif ($action === 'decrement' && $cart[$id]['quantity'] > 1) {
        $cart[$id]['quantity']--;
    }

    session()->put('cart', $cart);

    return response()->json([
        'success' => true,
        'new_quantity' => $cart[$id]['quantity']
    ]);
}


    public function remove($id)
{
    $cart = session()->get('cart', []);
    if (isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    return response()->json(['success' => true]);
}


    public function bulkAction(Request $request)
    {
        \Log::info('Fungsi terpanggil');
        \Log::info($request->all());

        $selected = $request->input('selected', []);
        $quantities = $request->input('quantity', []);
        $cart = session()->get('cart', []);

        if (empty($selected)) {
            return redirect()->route('public.cart.index')->with('error', 'Tidak ada produk yang dipilih.');
        }

        foreach ($selected as $id) {
            if (isset($cart[$id]) && isset($quantities[$id])) {
                $cart[$id]['quantity'] = max(1, intval($quantities[$id]));
            }
        }

        session()->put('cart', $cart);
        session()->put('selected_checkout_items', $selected);

        $checkoutItems = [];
        foreach ($selected as $id) {
            if (isset($cart[$id])) {
                $item = $cart[$id];
                $checkoutItems[$id] = [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'image' => $item['image'] ?? null,
                ];
            }
        }

        session()->put('checkout_items', $checkoutItems);

        return redirect()->route('public.cart.checkout');
    }

    public function checkout()
{
    $cart = session()->get('cart', []);
    $selected = session()->get('selected_checkout_items', []);

    // Jika belum ada produk yang dipilih, redirect balik ke keranjang
    if (empty($selected)) {
        return redirect()->route('public.cart.index')->with('error', 'Silakan pilih produk terlebih dahulu.');
    }

    $items = [];
    $total = 0;

    foreach ($selected as $id) {
        if (isset($cart[$id])) {
            $item = $cart[$id];
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;

            $items[] = [
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'image' => $item['image'] ?? null,
                'subtotal' => $subtotal,
            ];
        }
    }

    $ongkir = \App\Models\Ongkir::first()->harga ?? 0;
    $grandTotal = $total + $ongkir;

    return view('public.cart.checkout', compact('items', 'total', 'ongkir', 'grandTotal'));
}

    
    
    public function processCheckout(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|in:Kota Tangerang',
            'district' => 'required|string',
            'subdistrict' => 'required|string',
            'address' => 'required|string',
            'phone' => ['required', 'regex:/^\d+$/', 'max:20'],
           'payment_method' => 'required|in:qris,cod,transfer',
        ], [
            'phone.regex' => 'Nomor telepon harus berupa angka 10–13 digit.',
            'city.in' => 'Checkout hanya tersedia untuk Kota Tangerang.',
        ]);
    
        $cart = session()->get('checkout_items', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang kosong');
        }
    
        // Validasi stok
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || $product->stock < $item['quantity']) {
                return back()->with('error', 'Stok produk "' . $item['name'] . '" tidak mencukupi.');
            }
        }

          // Hitung subtotal semua produk
    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }

    // Ambil ongkir dari db
    $ongkir = Ongkir::first()->harga ?? 0;

    // Total akhir
    $grandTotal = $subtotal + $ongkir;

        $fullAddress = $request->address . ', Kel. ' . $request->subdistrict . ', Kec. ' . $request->district . ', ' . $request->city;
        
        // Simpan transaksi
        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'address' => $fullAddress,
            'city' => $request->city,
            'district' => $request->district,
            'subdistrict' => $request->subdistrict,
            'phone' => $request->phone,
            'payment_method' => $request->payment_method,
            'status' => 'Belum Bayar',
            'total_price' => $subtotal,
           'ongkir' => $ongkir,
          'expires_at' => in_array($request->payment_method, ['qris', 'transfer']) ? now()->addHours(6) : null,
            'total' => $grandTotal, // total barang + ongkir
            'cart_data' => json_encode($cart),
        ]);
    
    
        // Simpan detail & kurangi stok
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $product->stock -= $item['quantity'];
                $product->save();
    
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
            }
        }
    
        // Generate kode transaksi
        $transaction->transaction_code = 'PPT' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT) . '-' . now()->format('Ymd');
        $transaction->save();
    
        // ✅ Fix: Gunakan status shipment "belum bayar"
        Shipment::create([
            'transaction_id' => $transaction->id,
            'status' => 'belum bayar', // <--- ini penting
            'note' => 'Pesanan dalam proses',
        ]);
    
        // Bersihkan session keranjang
        session()->forget('cart');
        session()->forget('checkout_items');
        session()->forget('selected_checkout_items');

    
        return redirect()->route('public.checkout.success', ['id' => $transaction->id]);
    }
    


public function struk($id)
{
    $transaction = Transaction::with('details.product')->findOrFail($id);

    $total = 0;
    foreach ($transaction->details as $detail) {
        $total += $detail->quantity * $detail->price;
    }

    // Jika show_loading=1 tampilkan loading saja, BUKAN struk
    if (request()->has('show_loading')) {
        return view('public.checkout.loading', [
            'transaction_id' => $transaction->id
        ]);
    }

    return view('public.checkout.struk', compact('transaction', 'total'));
}


    
    
public function konfirmasiTransfer($id)
{
    $transaction = Transaction::findOrFail($id);

    // Update status pembayaran
    $transaction->status_pembayaran = 'waiting_verification'; // misalnya butuh verifikasi manual
    $transaction->save();

    return redirect()->route('public.checkout.struk', $id)->with('success', 'Bukti transfer telah dikirim, menunggu verifikasi.');
}

public function uploadBukti(Request $request, $id)
{
    \Log::info('Masuk ke uploadBukti() dengan ID: ' . $id);

    $request->validate([
        'payment_proof' => 'required|image|max:20480',
    ]);

    $transaction = Transaction::findOrFail($id);

    // Jika sudah lunas, tidak boleh upload lagi
    if ($transaction->status_pembayaran === 'lunas') {
        return redirect()->back()->with('error', 'Transaksi ini sudah dibayar.');
    }

    if ($request->hasFile('payment_proof')) {
        $path = $request->file('payment_proof')->store('bukti', 'public');

        $transaction->payment_proof = $path;

        // ✅ Ubah status_pembayaran menjadi menunggu verifikasi
        $transaction->status_pembayaran = 'waiting_verification';
        $transaction->save();
    }

    return redirect()->route('public.checkout.loading', [
    'id' => $transaction->id
])->with('success', 'Bukti pembayaran berhasil dikirim.');

}


 


}

