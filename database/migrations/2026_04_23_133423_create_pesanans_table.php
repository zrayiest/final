<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_unik')->unique(); // BSIS-XXX [cite: 110]
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete(); // Nasabah [cite: 110]
            $table->integer('tipe_layanan')->comment('1=Jemput, 2=Setor Mandiri'); // [cite: 110]
            $table->integer('estimasi_kemasan')->nullable(); // Dari admin [cite: 111]
            $table->foreignId('id_alamat')->nullable()->constrained('alamats')->cascadeOnDelete(); // Null jika Drop-in [cite: 112]
            $table->foreignId('id_armada')->nullable()->constrained('armadas')->cascadeOnDelete(); // Armada yang diminta [cite: 112]
            $table->date('tanggal_layanan')->nullable(); // [cite: 113]
            $table->foreignId('jadwal_harian_id')->constrained('jadwal_harians')->cascadeOnDelete(); // Sesi waktu [cite: 113]
            $table->string('posisi_sampah')->nullable(); // Catatan letak [cite: 114]
            $table->integer('metode_pencairan')->comment('1=Tabungan, 2=Transfer, 3=E-Wallet'); // [cite: 115]
            $table->decimal('ongkos_jemput', 15, 2)->default(0); // [cite: 116]
            $table->integer('status')->default(1)->comment('1=pending, 2=validated, 3=process, 4=completed, 5=cancelled'); // [cite: 118]
            $table->string('keterangan')->nullable(); // Pesan admin [cite: 119]
            $table->integer('id_armada_aktual')->nullable(); // Armada sesungguhnya [cite: 119]
            $table->integer('is_update_ongkir')->default(1)->comment('1=tetap, 2=berubah'); // [cite: 120]
            $table->timestamps();
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
