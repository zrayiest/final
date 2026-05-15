<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Sesi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalSesiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hariList = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
            'Minggu',
        ];

        foreach ($hariList as $hari) {

            // Sabtu & Minggu libur
            $isLibur = in_array($hari, ['Sabtu', 'Minggu']);

            // buat jadwal
            $jadwal = Jadwal::create([
                'hari' => $hari,
                'status_libur' => $isLibur,
            ]);

            // kalau bukan libur → buat sesi
            if (!$isLibur) {

                // sesi pagi
                Sesi::create([
                    'id_jadwal' => $jadwal->id,
                    'jam_buka' => '08:00:00',
                    'jam_tutup' => '12:00:00',
                    'kouta_slot' => 10,
                ]);

                // sesi siang
                Sesi::create([
                    'id_jadwal' => $jadwal->id,
                    'jam_buka' => '13:00:00',
                    'jam_tutup' => '17:00:00',
                    'kouta_slot' => 10,
                ]);
            }
        }
    }
}
