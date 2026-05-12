<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sesi extends Model
{
    protected $table = 'sesis';
    protected $fillable = ['id_jadwal', 'jam_buka', 'jam_tutup', 'kouta_slot'];

    protected $casts = [
        'jam_buka' => 'datetime:H:i', // Cast ke format waktu
        'jam_tutup' => 'datetime:H:i', // Cast ke format waktu
        'kouta_slot' => 'integer', // Cast ke integer
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }
}
