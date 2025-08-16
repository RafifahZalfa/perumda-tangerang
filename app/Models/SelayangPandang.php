<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelayangPandang extends Model
{
    protected $table = 'selayang_pandang';
    protected $fillable = ['judul_1', 'deskripsi_1', 'judul_2', 'deskripsi_2', 'foto_selayang'];
}

