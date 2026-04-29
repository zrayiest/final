<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
