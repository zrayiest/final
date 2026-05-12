<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwals';
    protected $fillable = ['hari', 'status_libur'];

    protected $casts = [
        'status_libur' => 'boolean', // Pastikan status_libur di-cast ke boolean
    ];

    public function sesis()
    {
        return $this->hasMany(Sesi::class, 'id_jadwal');
    }

    public function isBuka()
    {
        return !$this->status_libur; // Jika status_libur false, berarti buka
    }
}
