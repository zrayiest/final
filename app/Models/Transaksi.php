<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $fillable = ['id_pesanan', 'waktu_transaksi', 'nominal_timbangan', 'potongan_ongkir', 'pendapatan_bersih', 'foto_nota'];
}
