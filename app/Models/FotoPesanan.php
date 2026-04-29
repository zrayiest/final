<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoPesanan extends Model
{
    protected $table = 'foto_pesanans';
    protected $fillable = ['id_pesanan', 'file_foto'];
}
