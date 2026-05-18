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
        'jadwal_harian_id',
        'posisi_sampah',
        'metode_pencairan',
        'ongkos_jemput',
        'status',
        'keterangan',
        'id_armada_aktual',
        'is_update_ongkir'
    ];

    public function jadwalHarian()
    {
        return $this->belongsTo(
            JadwalHarian::class,
            'jadwal_harian_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function alamat()
    {
        return $this->belongsTo(
            Alamat::class,
            'id_alamat'
        );
    }

    public function armada()
    {
        return $this->belongsTo(
            Armada::class,
            'id_armada'
        );
    }

    public function pesananSampahs()
    {
        return $this->hasMany(
            PesananSampah::class,
            'id_pesanan'
        );
    }
}
