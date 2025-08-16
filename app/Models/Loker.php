<?php

// app/Models/Loker.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loker extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'syarat', 'tanggal', 'cara_melamar'];
}

