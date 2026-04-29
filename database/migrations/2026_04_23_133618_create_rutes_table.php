<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rutes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_armada')->constrained('armadas');
            $table->foreignId('id_petugas')->constrained('users'); // Role Petugas Lapangan
            $table->string('nama'); // Penamaan rute
            $table->date('tanggal_jalan');
            $table->integer('status_rute')->comment('1=draft, 2=assigned, 3=on progress, 4=selesai');
            $table->integer('total_muatan'); // Total kemasan dalam rute ini
            $table->decimal('total_jarak', 10, 2);
            $table->timestamps();
            $table->index('tanggal_jalan');
            $table->index('status_rute');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rutes');
    }
};
