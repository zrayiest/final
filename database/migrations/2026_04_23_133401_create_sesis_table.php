<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_jadwal')->constrained('jadwals')->onDelete('cascade'); // Relasi hari [cite: 157]
            $table->time('jam_buka'); // Mulai operasional [cite: 157]
            $table->time('jam_tutup'); // Selesai/istirahat [cite: 158]
            $table->integer('kouta_slot'); // Jumlah slot penjemputan [cite: 159]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesis');
    }
};
