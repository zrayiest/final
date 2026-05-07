<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sampah extends Model
{
    protected $table = 'sampahs';

    protected $fillable = [
        'nama_sampah',
        'harga',
        'foto_sampah',
    ];

    protected $casts = [
        'harga' => 'decimal:0',
    ];

    public function getUrlFotoAttribute()
    {
        if ($this->foto_sampah) {
            return asset('storage/uploads/sampah/' . $this->foto_sampah);
        }

        return asset('images/no-image.png');
    }
}
