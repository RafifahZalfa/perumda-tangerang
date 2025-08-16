<?php

// app/Models/Agenda.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = ['judul', 'tanggal', 'deskripsi'];
}
