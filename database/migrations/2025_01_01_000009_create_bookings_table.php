<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel bookings (transaksi pemesanan tiket).
 *
 * Ini adalah tabel transaksi utama, jadi memakai Soft Deletes.
 *
 * ALUR STATUS (berjenjang):
 * pending   -> menunggu pembayaran & verifikasi kasir
 * paid     -> kasir sudah memverifikasi pembayaran, tiket terbit
 * confirmed-> tiket sudah dipakai (sudah check-in di studio)
 * cancelled-> dibatalkan oleh user / kasir
 * expired  -> kadaluarsa (tidak dibayar sampai batas waktu)
 * refunded -> sudah dikembalikan dananya
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique(); // contoh: BKG20250101ABC123
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('showtime_id')->constrained()->cascadeOnDelete();
            $table->foreignId('promo_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('total_seats')->default(1);
            $table->unsignedInteger('subtotal')->default(0);   // total harga kursi
            $table->unsignedInteger('discount')->default(0);   // potongan dari promo
            $table->unsignedInteger('service_fee')->default(0); // biaya layanan
            $table->unsignedInteger('total')->default(0);       // total yang harus dibayar
            $table->enum('status', ['pending', 'paid', 'confirmed', 'cancelled', 'expired', 'refunded'])
                ->default('pending');
            $table->enum('payment_method', ['qris', 'bank_transfer', 'cash'])->nullable();
            $table->text('note')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes(); // <-- Soft Deletes pada tabel transaksi utama

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
