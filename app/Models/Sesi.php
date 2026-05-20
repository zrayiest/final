<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sesi extends Model
{
    protected $table = 'sesis';
    protected $fillable = ['id_jadwal', 'jam_buka', 'jam_tutup', 'kouta_slot'];

    protected $casts = [
        'jam_buka' => 'string',
        'jam_tutup' => 'string',
        'kouta_slot' => 'integer',
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal');
    }
}
