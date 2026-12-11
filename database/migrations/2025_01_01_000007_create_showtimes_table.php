<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel showtimes (jadwal tayangi film).
 *
 * Satu film bisa punya banyak jadwal, dan satu jadwal dipakai di satu studio.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('showtimes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('studio_id')->constrained()->cascadeOnDelete();
            $table->dateTime('starts_at'); // mulai tayang
            $table->dateTime('ends_at');   // selesai tayang
            $table->unsignedInteger('price')->default(35000); // harga override per jadwal
            $table->enum('status', ['scheduled', 'playing', 'finished', 'cancelled'])->default('scheduled');
            $table->timestamps();

            $table->index('starts_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('showtimes');
    }
};
