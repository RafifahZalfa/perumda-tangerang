<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $table = 'visitors'; // Nama tabel

    // Kolom yang dapat diisi (mass assignable)
    protected $fillable = ['ip_address', 'user_agent'];

    // Jika Anda tidak ingin menggunakan timestamps, set false
    public $timestamps = true;
}
