<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alamats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade'); // Milik siapa [cite: 84]
            $table->string('inisial');
            $table->string('detail_jalan'); // Detail jalan & nomor rumah [cite: 84]
            $table->string('patokan')->nullable(); // Ciri fisik lokasi [cite: 85]
            $table->decimal('latitude', 10, 8); // Koordinat GPS [cite: 85]
            $table->decimal('longitude', 11, 8); // Koordinat GPS [cite: 85]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamats');
    }
};
