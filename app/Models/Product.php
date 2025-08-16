<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <- Tambahkan baris ini
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'image', 'kategori_id', 'stock'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id'); 
    }
    

    public function transactions()
    {
        return $this->belongsToMany(Transaction::class, 'transaction_products')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
    
    public function transactionProducts()
{
    return $this->hasMany(TransactionProduct::class);
}

}