<?php

namespace Database\Seeders;

use App\Models\Extra;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PerlengkapanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $perlengkapans = [
            ['nama' => 'Sarung Tangan'],
            ['nama' => 'Masker'],
            ['nama' => 'Baju Pelindung'],
            ['nama' => 'Sepatu Bot'],
            ['nama' => 'Kacamata Pelindung'],
            ['nama' => 'Topi Pelindung'],
            ['nama' => 'Rompi Reflektif'],
            ['nama' => 'Alat Pengukur Berat'],
            ['nama' => 'Alat Pengukur Volume'],
            ['nama' => 'Alat Pengukur Jarak'],
        ];

        foreach ($perlengkapans as $perlengkapan) {
            Extra::create($perlengkapan);
        }
    }
}
