<?php

namespace Database\Seeders;

use App\Models\Armada;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DaftarArmadaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kendaraan = ['Motor', 'Roda Tiga', 'Pick Up'];

        for ($i = 0; $i < 10; $i++) {
            foreach ($kendaraan as $jenis) {

                $plat_nomor = 'L ' . rand(1000, 9999) . ' ' .
                    chr(rand(65, 90)) .
                    chr(rand(65, 90)) .
                    chr(rand(65, 90));

                Armada::create([
                    'jenis_armada' => $jenis,
                    'plat_nomor' => $plat_nomor,
                    'kapasitas' => match ($jenis) {
                        'Motor' => 10,
                        'Roda Tiga' => 30,
                        'Pick Up' => 60,
                        default => 0,
                    },
                    'tarif_per_km' => match ($jenis) {
                        'Motor' => 5000,
                        'Roda Tiga' => 10000,
                        'Pick Up' => 20000,
                        default => 10000,
                    },
                ]);
            }
        }
    }
}
