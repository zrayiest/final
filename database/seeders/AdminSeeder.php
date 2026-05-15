<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@gmail.com'
            ],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'no_telp' => '08123456789',
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::updateOrCreate(
            [
                'email' => 'nasabah@gmail.com'
            ],
            [
                'name' => 'Nasabah',
                'password' => Hash::make('nasabah123'),
                'no_telp' => '08123456789',
                'kategori_nasabah' => 1,
                'nama_bank' => 'Bank BRI',
                'no_rekening' => '1234567890',
                'no_buku_tabungan' => 'BSIS-1234567890',
                'role' => User::ROLE_NASABAH,
            ]
        );
    }
}
