<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    protected $fillable = ['deskripsi', 'foto_sampul'];

    public function album_photos()
    {
        return $this->hasMany(AlbumPhoto::class);
    }
}