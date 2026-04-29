<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananItem extends Model
{
    protected $table = 'pesanan_items';
    protected $fillable = ['id_pesanan', 'id_extra', 'kuantitas'];
}
