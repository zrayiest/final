<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profils', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi')->default('Bank Sampah');
            $table->string('alamat')->nullable();
            $table->decimal('latitude_depot', 10, 8)->nullable();
            $table->decimal('longitude_depot', 11, 8)->nullable(); // Titik koordinat GPS [cite: 91]
            $table->string('kontak_cs')->nullable(); // Nomor WA/Telp CS [cite: 91]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profils');
    }
};
