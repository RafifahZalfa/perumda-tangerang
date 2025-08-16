<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tupoksi extends Model
{
    protected $table = 'tupoksis';
    protected $fillable = ['judul_1', 'deskripsi_1', 'judul_2', 'deskripsi_2', 'foto_tupoksi'];
}
