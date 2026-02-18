<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Region extends Model
{
    use HasFactory, HasUuids;

    // Nama tabel tunggal sesuai Supabase
    protected $table = 'region';

    protected $fillable = [
        'name',
    ];
    
    // Matikan updated_at jika kolom tidak ada
    // const UPDATED_AT = null; 

    // --- RELASI ---

    public function cabangs()
    {
        return $this->hasMany(Cabang::class, 'region_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'region_id');
    }
}