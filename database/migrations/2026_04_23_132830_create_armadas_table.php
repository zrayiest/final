<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('armadas', function (Blueprint $table) {
            $table->id(); // Primary key 
            $table->string('jenis_armada'); // Contoh: Tossa, Pick-up [cite: 94]
            $table->string('plat_nomor'); // Plat nomor kendaraan [cite: 94]
            $table->integer('kapasitas'); // Kapasitas maksimal (kemasan/karung) [cite: 95]
            $table->decimal('tarif_per_km', 10, 2); // Acuan tarif dasar [cite: 95]
            $table->string('foto_armada')->nullable(); // Link/file foto untuk UI [cite: 96]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('armadas');
    }
};
