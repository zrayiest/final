<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pesanan')->constrained('pesanans')->onDelete('cascade'); // [cite: 124]
            $table->string('file_foto'); // Nama/link file bukti visual [cite: 124]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_pesanans');
    }
};
