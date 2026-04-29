<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pesanan')->constrained('pesanans')->onDelete('cascade');
            $table->dateTime('waktu_transaksi');
            $table->decimal('nominal_timbangan', 15, 2); // Total kotor
            $table->decimal('potongan_ongkir', 15, 2); // Ongkos jemput
            $table->decimal('pendapatan_bersih', 15, 2); // Uang untuk nasabah
            $table->string('foto_nota'); // Bukti nota fisik
            $table->timestamps();
            $table->index('waktu_transaksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
