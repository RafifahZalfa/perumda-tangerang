<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasar extends Model
{
    use HasFactory;

    protected $table = 'pasars';

    protected $fillable = [
        'nama_pasar', 'lokasi', 'kelurahan', 'luas_lahan',
        'luas_bangunan', 'status', 'pemilik', 'dikelola',
        'jumlah_kios', 'jumlah_los', 'total_ruang_dagang',
        'jumlah_pkl_luar', 'kapasitas', 'latitude', 'longitude',
        'deskripsi', 'foto_pasar',
    ];
    

    public function hargaAkomodasis()
    {
        return $this->hasMany(HargaAkomodasi::class, 'id_pasar');
    }
}
