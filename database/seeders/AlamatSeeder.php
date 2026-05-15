<?php

namespace Database\Seeders;

use App\Models\Alamat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlamatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Alamat::create([
            'id_user' => 2,
            'inisial' => 'Rumah',
            'detail_jalan' => 'Jl. Raya Darmo No. 45, Surabaya',
            'patokan' => 'Dekat Kebun Binatang Surabaya',
            'latitude' => -7.291540,
            'longitude' => 112.739770,
        ]);

        Alamat::create([
            'id_user' => 2,
            'inisial' => 'Kantor',
            'detail_jalan' => 'Jl. Ahmad Yani No. 120, Surabaya',
            'patokan' => 'Sebelah Royal Plaza',
            'latitude' => -7.309300,
            'longitude' => 112.729800,
        ]);

        Alamat::create([
            'id_user' => 2,
            'inisial' => 'Kos',
            'detail_jalan' => 'Jl. Ketintang Madya No. 12, Surabaya',
            'patokan' => 'Dekat UNESA Ketintang',
            'latitude' => -7.311200,
            'longitude' => 112.729000,
        ]);

        Alamat::create([
            'id_user' => 2,
            'inisial' => 'Gudang',
            'detail_jalan' => 'Jl. Margomulyo Industri No. 88, Surabaya',
            'patokan' => 'Dekat Terminal Margomulyo',
            'latitude' => -7.233800,
            'longitude' => 112.692500,
        ]);

        Alamat::create([
            'id_user' => 2,
            'inisial' => 'Apartemen',
            'detail_jalan' => 'Jl. Mayjen Sungkono No. 89, Surabaya',
            'patokan' => 'Dekat Ciputra World Surabaya',
            'latitude' => -7.278900,
            'longitude' => 112.734500,
        ]);
    }
}
