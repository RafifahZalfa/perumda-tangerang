<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;
use App\Models\TransactionProduct; 
use App\Models\TransactionDetail; 
use App\Models\Product;
use Carbon\Carbon; 
use Illuminate\Support\Str;
use App\Models\Shipment;


class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function form()
    {
        $cart = session()->get('checkout_items', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('public.checkout.form', compact('cart', 'total'));
    }

   
   public function single($id)
{
    $product = Product::findOrFail($id);
    $quantity = 1;
    $total = $product->price * $quantity;
    $ongkir = \App\Models\Ongkir::first()->harga ?? 0;
    $grandTotal = $total + $ongkir;

    $user = auth()->user(); // ✅ ambil data user

    // ✅ Tambahkan daftar kecamatan
    $districts = [
        'Ciledug', 'Cipondoh', 'Karang Tengah', 'Larangan',
        'Pondok Aren', 'Pinang', 'Tangerang', 'Cibodas',
        'Periuk', 'Batuceper', 'Jatiuwung', 'Neglasari', 'Benda'
    ];

    return view('public.checkout.single', compact(
        'product', 'quantity', 'total', 'ongkir', 'grandTotal', 'user', 'districts'
    ));
}


    public function processSingle(Request $request)
{
    $request->validate([
        'product_id'      => 'required|exists:products,id',
        'quantity'        => 'required|integer|min:1',
        'name'            => 'nullable|string|max:100',
        'district'        => 'nullable|string',
        'subdistrict'     => 'nullable|string',
        'address_detail'  => 'nullable|string',
        'phone'           => 'nullable|numeric|digits_between:10,13',
        'payment_method'  => 'required|in:qris,transfer,cod',
    ]);

    $user = auth()->user();

    // Gunakan data dari request atau fallback ke user
    $name           = $request->input('name', $user->name);
    $district       = $request->input('district', $user->district);
    $subdistrict    = $request->input('subdistrict', $user->subdistrict);
    $address_detail = $request->input('address_detail', $user->address_detail);
    $phone          = $request->input('phone', $user->phone);

    $product = Product::findOrFail($request->product_id);

    // Hitung total
    $ongkir     = \App\Models\Ongkir::first()->harga ?? 0;
    $subtotal   = $product->price * $request->quantity;
    $total      = $subtotal + $ongkir;

    // Gabungkan alamat lengkap
    $fullAddress = "$address_detail, Kelurahan $subdistrict, Kecamatan $district, Kota Tangerang";

    // Validasi lokasi
    if (!Str::contains(strtolower($fullAddress), 'tangerang')) {
        return redirect()->back()->with('error', 'Alamat harus berada di Kota Tangerang.');
    }

    // Validasi stok
    if ($request->quantity > $product->stock) {
        return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
    }

    // Buat kode transaksi unik
    $kode = 'TRX-' . strtoupper(Str::random(6)) . '-' . Carbon::now()->format('His');

    // Simpan transaksi utama
    $transaction = Transaction::create([
        'user_id'           => $user->id,
        'name'              => $name,
        'address'           => $fullAddress,
        'phone'             => $phone,
        'payment_method'    => $request->payment_method,
        'status_pembayaran' => 'pending',
        'status_transaksi'  => $request->payment_method === 'cod' ? 'diproses' : 'menunggu',
        'total_price'       => $total,
        'ongkir'            => $ongkir,
       'expires_at' => in_array($request->payment_method, ['qris', 'transfer']) ? now()->addHours(6) : null,
        'status'            => $request->payment_method === 'cod' ? 'dikemas' : 'belum bayar',
        'cart_data'         => json_encode([[
            'name'     => $product->name,
            'price'    => $product->price,
            'quantity' => $request->quantity,
            'image'    => $product->image,
        ]]),
    ]);

    // Simpan shipment
    Shipment::create([
        'transaction_id' => $transaction->id,
        'status' => 'belum bayar'
    ]);

    // Simpan produk ke transaction_products
    TransactionProduct::create([
        'transaction_id' => $transaction->id,
        'quantity'       => $request->quantity,
        'product_id'     => $product->id,
        'price'          => $product->price,
    ]);

    // Simpan detail pengiriman
    TransactionDetail::create([
        'transaction_id' => $transaction->id,
        'product_id'     => $product->id,
        'quantity'       => $request->quantity,
        'price'          => $product->price,
        'name'           => $name,
        'address'        => $fullAddress,
        'phone'          => $phone,
    ]);

    // Kurangi stok
    $product->decrement('stock', $request->quantity);

    // Simpan alamat ke user jika ada perubahan
    $user->update([
        'name'           => $name,
        'phone'          => $phone,
        'district'       => $district,
        'subdistrict'    => $subdistrict,
        'address_detail' => $address_detail,
    ]);

    return redirect()->route('public.checkout.success', ['id' => $transaction->id]);
}


    
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('public.checkout.single', compact('product'));
    }

public function checkoutSuccess($id)
{
    $transaction = Transaction::with('details.product')->findOrFail($id);

    // Cek apakah expires_at ada dan sudah lewat
    if ($transaction->expires_at && Carbon::now()->gt($transaction->expires_at)) {
        return redirect()->route('home')->with('error', 'Waktu pembayaran telah habis.');
    }

    return view('public.checkout.struk', [
        'transaction' => $transaction,
        'ongkir' => $transaction->ongkir ?? 0,
        'total' => $transaction->total_price,
        'show_loading' => request()->get('show_loading') ?? false,
    ]);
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

    return redirect()->route('public.checkout.struk', [
        'id' => $transaction->id,
        'show_loading' => 1
    ])->with('success', 'Bukti pembayaran berhasil dikirim.');
}


   public function showSuccessPage($id)
{
    $transaction = Transaction::with('details.product')->findOrFail($id);

    return view('public.checkout.success', [
        'transaction' => $transaction,
        'ongkir' => $transaction->ongkir ?? 0,
        'total' => $transaction->total_price,
        'show_loading' => true
    ]);
}

}