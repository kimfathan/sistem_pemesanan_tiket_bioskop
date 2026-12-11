<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel booking_seats (detail kursi yang dipesan di dalam satu transaksi).
 *
 * Fungsinya:
 * 1. Menyimpan kursi apa saja yang dipesan pada transaksi tersebut.
 * 2. Menjadi penanda kursi yang SUDAH TERISI pada sebuah jadwal showtime.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('showtime_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seat_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('price'); // harga kursi ini saat dibeli (bisa beda tiap kursi)
            $table->timestamps();

            // Satu kursi tidak boleh terisi dua kali pada jadwal yang sama.
            $table->unique(['showtime_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_seats');
    }
};
