<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Tambahin baris ini biar datanya bisa disimpen
    protected $fillable = ['nama', 'nim', 'jurusan']; 
}