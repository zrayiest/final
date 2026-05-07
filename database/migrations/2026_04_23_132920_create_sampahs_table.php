<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sampahs', function (Blueprint $table) {
            $table->id(); // Primary key 
            $table->string('nama_sampah'); // Contoh: Kardus, Botol PET [cite: 100]
            $table->decimal('harga', 12, 0); // Estimasi harga beli per kg [cite: 100]
            $table->string('foto_sampah')->nullable(); // Gambar untuk antarmuka [cite: 101]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sampahs');
    }
};
