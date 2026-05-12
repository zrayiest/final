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

    protected $casts = [
        'tarif_per_km' => 'decimal:0',
    ];

    public function getUrlFotoAttribute()
    {
        if ($this->foto_armada) {
            return asset('storage/uploads/armada/' . $this->foto_armada);
        }

        return asset('images/no-image.png');
    }
}
