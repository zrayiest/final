<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('titik_rutes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_rute')->constrained('rutes')->onDelete('cascade');
            $table->foreignId('id_pesanan')->constrained('pesanans');
            $table->integer('urutan_pesanan'); // Hasil urutan algoritma
            $table->integer('jumlah_angkut'); // Muatan di titik ini
            $table->timestamps();
            $table->index(['id_rute', 'urutan_pesanan']); // Composite index
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('titik_rutes');
    }
};
