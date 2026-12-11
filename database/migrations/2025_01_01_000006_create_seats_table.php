<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel seats (kursi dalam satu studio).
 *
 * "seat_code" adalah kode unik kursi, contoh: "A1", "A2", "B1".
 * Tipe kursi (regular/premium/vip) menentukan harga tambahan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('studio_id')->constrained()->cascadeOnDelete();
            $table->string('row_label', 5);      // nama baris: A, B, C, ...
            $table->unsignedSmallInteger('number'); // nomor kursi: 1, 2, 3, ...
            $table->string('seat_code', 10)->unique(); // gabungan baris + nomor, misal "A1"
            $table->enum('type', ['regular', 'premium', 'vip'])->default('regular');
            $table->integer('price_modifier')->default(0); // selisih harga terhadap harga film
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
