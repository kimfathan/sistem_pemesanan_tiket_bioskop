<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel movies (film yang sedang diputar).
 *
 * Catatan: memakai SoftDeletes (kolom deleted_at) supaya film yang sudah
 * dihapus masih tersimpan di database dan bisa dipulihkan / diaudit.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('synopsis')->nullable();
            $table->string('director')->nullable();
            $table->string('cast')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(120);
            $table->decimal('rating', 3, 1)->default(0);
            $table->date('release_date')->nullable();
            $table->string('poster_path')->nullable();   // lokasi file poster di folder storage
            $table->string('trailer_url')->nullable();
            $table->unsignedInteger('price')->default(35000); // harga dasar tiket (per kursi)
            $table->enum('status', ['draft', 'playing', 'archived'])->default('playing');
            $table->boolean('is_featured')->default(false); // tampil di banner halaman depan
            $table->timestamps();
            $table->softDeletes(); // <-- Soft Deletes
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
