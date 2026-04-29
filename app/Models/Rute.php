<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rute extends Model
{
    protected $table = 'rutes';
    protected $fillable = ['id_armada', 'id_petugas', 'nama', 'tanggal_jalan', 'status_rute', 'total_muatan', 'total_jarak'];
}
