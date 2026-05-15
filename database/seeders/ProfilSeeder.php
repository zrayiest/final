<?php

namespace Database\Seeders;

use App\Models\Profil;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profil::create([
            'nama_instansi' => 'Bank Sampah Induk Surabaya',
            'alamat' => 'Jl. Raya Menur No.31-A, Manyar Sabrangan, Kec. Mulyorejo, Surabaya, Jawa Timur 60116',
            'latitude_depot' => -7.2782297,
            'longitude_depot' => 112.7629409,
            'kontak_cs' => '081234567890',
        ]);
    }
}
