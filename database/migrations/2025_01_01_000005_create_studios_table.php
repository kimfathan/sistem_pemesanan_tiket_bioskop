<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel studios (ruangan bioskop).
 *
 * Contoh: Studio 1, Studio 2, Studio 3. Tiap studio punya banyak kursi
 * (relasi One-to-Many ke tabel seats).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studios', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 10)->unique(); // contoh: S1, S2
            $table->unsignedSmallInteger('total_rows')->default(8);
            $table->unsignedSmallInteger('total_seats')->default(40);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studios');
    }
};
