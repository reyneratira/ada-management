<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiketBantuan extends Model
{
    use HasFactory;

    protected $table = 'tiket_bantuan';

    protected $fillable = [
        'name',
        'kategori',
        'deskripsi',
    ];

    // Karena ID-nya Auto Increment Integer, default Laravel sudah cocok.
    
    const UPDATED_AT = null;
}