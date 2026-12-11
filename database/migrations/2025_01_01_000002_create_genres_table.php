<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel genre (Action, Drama, Sci-Fi, ...).
 *
 * Satu film bisa punya banyak genre, dan satu genre bisa dipakai banyak film.
 * Hubungan Many-to-Many ini dibuat lewat tabel pivot "genre_movie".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('genres');
    }
};
