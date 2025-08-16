<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    use HasFactory;

    // Nama tabel di database (opsional jika nama tabel sesuai konvensi Laravel)
    protected $table = 'satuans';

    // Kolom yang bisa diisi secara mass-assignment
    protected $fillable = ['nama_satuan'];

    /**
     * Relasi ke model HargaAkomodasi.
     * Satu satuan dapat memiliki banyak harga akomodasi.
     */
    public function hargaAkomodasis()
    {
        return $this->hasMany(HargaAkomodasi::class, 'satuan_id');
    }

    public function products()
{
    return $this->hasMany(Product::class, 'satuan_id');
}

}
