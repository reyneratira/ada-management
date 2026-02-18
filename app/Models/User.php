<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids; // Wajib untuk UUID

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuids;

    protected $table = 'users';

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'region_id',
        'cabang_id',
    ];

    // Sembunyikan password saat data dikirim sebagai JSON/Array
    protected $hidden = [
        'password',
    ];

    // Casting tipe data
    protected $casts = [
        'password' => 'hashed',
    ];
    
    // Konfigurasi Timestamp (DB tidak menggunakan updated_at)
    const UPDATED_AT = null; 

    // --- RELASI ---

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'cabang_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'user_id');
    }
}