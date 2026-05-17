<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\User;
use App\Models\Alamat;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            JadwalSesiSeeder::class,
            ProfilSeeder::class,
            AlamatSeeder::class,
            DaftarSampahSeeder::class,
            DaftarArmadaSeeder::class,
            PerlengkapanSeeder::class,
        ]);
    }
}
