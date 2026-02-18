<?php

namespace App\Models;

use App\Traits\EnsuresRlsSession;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Absensi extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'absensi';

    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'status',
        'keterangan',
        'lokasi_lat',
        'lokasi_long',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'lokasi_lat' => 'float',
        'lokasi_long' => 'float',
        // jam_masuk & keluar dibiarkan string atau bisa di-cast ke 'immutable_time'
    ];

    const UPDATED_AT = null;

    // --- RELASI ---

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}