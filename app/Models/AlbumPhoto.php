<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlbumPhoto extends Model
{
    use HasFactory;

    protected $fillable = ['galeri_id', 'foto'];

    public function galeri()
    {
        return $this->belongsTo(Galeri::class);
    }
}
