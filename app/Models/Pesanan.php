<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';
    protected $fillable = [
        'kode_unik',
        'id_user',
        'tipe_layanan',
        'estimasi_kemasan',
        'id_alamat',
        'id_armada',
        'tanggal_layanan',
        'id_slot',
        'posisi_sampah',
        'metode_pencairan',
        'ongkos_jemput',
        'status',
        'keterangan',
        'id_armada_aktual',
        'is_update_ongkir'
    ];
}
