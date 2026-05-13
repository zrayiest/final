<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable(); // Bisa null untuk pengguna yang mendaftar lewat Google/Facebook
            $table->string('no_telp'); // Nomor WhatsApp [cite: 78]
            $table->integer('kategori_nasabah')->comment('1=Individu, 2=Instansi')->nullable(); // [cite: 78]
            $table->string('nama_bank')->nullable(); // [cite: 78]
            $table->string('no_rekening')->nullable(); // Untuk pencairan dana [cite: 78]
            $table->string('no_buku_tabungan')->nullable(); // Nomor buku BSIS [cite: 79]
            $table->integer('role')->comment('1=Nasabah, 2=Admin, 3=Petugas'); // [cite: 80]
            $table->rememberToken();
            $table->timestamps();
            $table->index('role');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
