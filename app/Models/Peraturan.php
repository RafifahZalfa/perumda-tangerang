<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peraturan extends Model
{
    protected $fillable = ['judul', 'tanggal', 'pdf_path'];
}
