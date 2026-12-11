<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel promos (kode diskon).
 *
 * Contoh kode: "HEMAT10" (potongan 10%) atau "NEWUSER" (potongan Rp20.000).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('discount_percent')->default(0); // diskon persen (0-100)
            $table->unsignedInteger('max_discount')->default(0);           // batas potongan rupiah
            $table->unsignedInteger('min_total')->default(0);             // minimal belanja
            $table->unsignedInteger('quota')->default(0);                 // kuota pemakaian (0 = tak terbatas)
            $table->unsignedInteger('used_count')->default(0);
            $table->date('starts_at');
            $table->date('ends_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
