<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel payments (riwayat pembayaran).
 *
 * Satu transaksi (booking) bisa punya lebih dari satu baris pembayaran,
 * misalnya user coba bayar dengan QRIS lalu gagal, lalu bayar lagi via bank.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('method', ['qris', 'bank_transfer', 'cash']);
            $table->unsignedInteger('amount');
            $table->enum('status', ['pending', 'success', 'failed', 'refunded'])->default('pending');
            $table->string('reference', 60)->nullable(); // nomor bukti transfer / id QRIS
            $table->string('proof_path')->nullable();    // path file bukti di Laravel Storage
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
