<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Profil extends Model
{
    protected $table = 'profils';

    protected $fillable = [
        'nama_instansi',
        'alamat',
        'latitude_depot',
        'longitude_depot',
        'kontak_cs'
    ];

    protected $casts = [
        'latitude_depot' => 'decimal:8',
        'longitude_depot' => 'decimal:8',
    ];

    // Accessor untuk koordinat
    public function getCoordinateAttribute(): ?string
    {
        if (!$this->latitude_depot || !$this->longitude_depot) {
            return null;
        }

        return "{$this->latitude_depot},{$this->longitude_depot}";
    }

    // Scope untuk mendapatkan profil default
    public static function getDefault(): self
    {
        return self::firstOrCreate(['id' => 1]);
    }
}
