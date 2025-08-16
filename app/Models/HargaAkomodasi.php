<?php

// app/Models/HargaAkomodasi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HargaAkomodasi extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_akomodasi',
        'harga',
        'satuan_id',
        'kategori_id',
        'pasar_id',
        'akomodasi_date', // tambahkan kolom lain jika diperlukan
    ];
    // Relasi lainnya (jika ada) misalnya kategori, pasar
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function pasar()
    {
        return $this->belongsTo(Pasar::class);
    }
    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

}

