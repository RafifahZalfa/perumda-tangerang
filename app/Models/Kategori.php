<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris'; // Pastikan nama tabel benar
    protected $fillable = ['slug', 'foto_kategori', 'nama_kategori']; // Sesuaikan kolom
    
    
}
