<?php

// app/Models/VisiMisi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisiMisi extends Model
{
    protected $table = 'visi_misi';
    protected $fillable = ['judul_1', 'deskripsi_1', 'judul_2', 'deskripsi_2', 'foto_visimisi'];
}
