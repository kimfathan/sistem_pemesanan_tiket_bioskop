<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel tickets (e-ticket yang terbit setelah pembayaran diverifikasi).
 *
 * Satu booking bisa menghasilkan beberapa tiket (satu per kursi).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('ticket_code', 25)->unique(); // kode tiket unik
            $table->string('seat_code');                 // denormalisasi: kode kursi
            $table->string('movie_title');               // denormalisasi: judul film saat tiket terbit
            $table->dateTime('showtime_at');             // denormalisasi: jadwal tayang
            $table->unsignedInteger('price');
            $table->enum('status', ['issued', 'used', 'void'])->default('issued');
            $table->timestamp('issued_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
