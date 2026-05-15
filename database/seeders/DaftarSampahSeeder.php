<?php

namespace Database\Seeders;

use App\Models\Sampah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DaftarSampahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sampah::insert([
            [
                'nama_sampah' => 'Plastik',
                'harga' => 1000,
                'foto_sampah' => 'uploads/sampah/1778158245.jpeg'
            ],
            [
                'nama_sampah' => 'Kertas',
                'harga' => 800,
                'foto_sampah' => 'uploads/sampah/1778158464.jpeg'
            ],
            [
                'nama_sampah' => 'Logam',
                'harga' => 1500,
                'foto_sampah' => 'uploads/sampah/1778159853.jpg'
            ],
            [
                'nama_sampah' => 'Kaca',
                'harga' => 1200,
                'foto_sampah' => 'uploads/sampah/1778159905.jpg'
            ],
            [
                'nama_sampah' => 'Elektronik',
                'harga' => 2000,
                'foto_sampah' => 'uploads/sampah/1778162086.png'
            ],
            [
                'nama_sampah' => 'Organik',
                'harga' => 500,
                'foto_sampah' => 'uploads/sampah/1778162310.jpg'
            ],
            [
                'nama_sampah' => 'Tekstil',
                'harga' => 700,
                'foto_sampah' => 'uploads/sampah/1778853288.jpg'
            ],
            [
                'nama_sampah' => 'Kayu',
                'harga' => 900,
                'foto_sampah' => 'uploads/sampah/1778853316.jpg'
            ],
            [
                'nama_sampah' => 'Baterai',
                'harga' => 2500,
                'foto_sampah' => 'uploads/sampah/1778158245.jpeg'
            ],
            [
                'nama_sampah' => 'Lainnya',
                'harga' => 600,
                'foto_sampah' => 'uploads/sampah/1778158464.jpeg'
            ],
        ]);
    }
}
