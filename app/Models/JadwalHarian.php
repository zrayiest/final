<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalHarian extends Model
{
    protected $table = 'jadwal_harians';

    protected $fillable = [
        'sesi_id',
        'tanggal',
        'slot_terisi',
    ];

    public function sesi()
    {
        return $this->belongsTo(Sesi::class, 'sesi_id');
    }

    public function pesanan()
    {
        return $this->hasMany(
            Pesanan::class,
            'jadwal_harian_id'
        );
    }
}
