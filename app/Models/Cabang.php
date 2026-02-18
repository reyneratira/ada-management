<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Cabang extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'cabang';

    protected $fillable = [
        'name',
        'region_id',
        'alamat',
        'latitude',
        'longitude',
        'radius_meter',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'radius_meter' => 'integer',
    ];

    const UPDATED_AT = null;

    // --- RELASI ---

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'cabang_id');
    }
}