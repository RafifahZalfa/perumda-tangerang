<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Carbon\Carbon;



class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'address',
        'phone',
        'payment_method',
        'transaction_code',
        'status',
        'cart_data',
        'total_price',
        'ongkir',
        'status_pembayaran', 
        'status_transaksi',
        'expires_at',
    ];
    
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'transaction_products')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
    
    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }
    
    public function transactionProducts()
{
    return $this->hasMany(TransactionProduct::class);
}


public function details()
{
    return $this->hasMany(TransactionDetail::class);
}

protected static function booted()
{
    static::created(function ($transaction) {
        $transaction->transaction_code = 'PPT' . str_pad($transaction->id, 5, '0', STR_PAD_LEFT) . '-' . now()->format('Ymd');
        $transaction->save();
    });
}


public function belumBayar()
{
    $transactions = Transaction::with('details.product')
        ->where('status_pembayaran', 'pending')
        ->where('expires_at', '>', Carbon::now())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('public.transaksi.belum-bayar', compact('transactions'));
}



}