<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananSampah extends Model
{
    protected $table = 'pesanan_sampahs';
    protected $fillable = ['id_pesanan', 'id_sampah'];
}
