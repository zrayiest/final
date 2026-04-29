<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
    protected $table = 'armadas';

    protected $fillable = [
        'jenis_armada',
        'plat_nomor',
        'kapasitas',
        'tarif_per_km',
        'foto_armada',
    ];
}
