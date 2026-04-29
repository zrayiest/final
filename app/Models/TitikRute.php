<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitikRute extends Model
{
    protected $table = 'titik_rutes';
    protected $fillable = ['id_rute', 'id_pesanan', 'urutan_pesanan', 'jumlah_angkut'];
}
