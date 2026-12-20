<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Payment;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Service Transaksi Tiket.
 *
 * Di sinilah "alur bisnis" aplikasi berada:
 *
 *   PENONTON                          KASIR
 *   --------------------------------  --------------------------------
 *   pilih kursi
 *   createBooking()  -> status PENDING
 *   bayar + upload bukti
 *                                     verifyPayment() -> status PAID
 *                                     (tiket otomatis terbit)
 *
 * Semua proses yang menyentuh lebih dari satu tabel dibungkus DB::transaction(),
 * supaya kalau ada error di tengah, semua perubahan dibatalkan (tidak ada data setengah jadi).
 */
class BookingService
{
    public function __construct(
        private readonly PromoService $promoService,
    ) {}

    /** Biaya layanan tetap per transaksi. */
    public const SERVICE_FEE = 3000;

    /**
     * Membuat transaksi booking baru.
     *
     * @param  array<int>  $seatIds  daftar id kursi yang dipilih
     * @param  string|null  $promoCode  kode promo (boleh null)
     */
    public function createBooking(
        User $user,
        Showtime $showtime,
        array $seatIds,
        ?string $promoCode = null,
        ?string $note = null,
    ): Booking {
        $seatIds = array_values(array_unique(array_map('intval', $seatIds)));

        if (empty($seatIds)) {
            throw new RuntimeException('Minimal pilih 1 kursi.');
        }

        // DB::transaction = semua query di dalam Closure akan commit bersama-sama.
        // Kalau ada exception, semua perubahan otomatis di-rollback.
        return DB::transaction(function () use ($user, $showtime, $seatIds, $promoCode, $note) { 
            // 1. Kunci baris kursi yang dipilih supaya tidak ada dua orang membeli kursi yang sama
            //    secara bersamaan (baris database dikunci sampai transaction selesai).
            $seats = Seat::whereIn('id', $seatIds)
                ->where('studio_id', $showtime->studio_id)
                ->lockForUpdate()
                ->get();

            if ($seats->count() !== count($seatIds)) {
                throw new RuntimeException('Kursi yang dipilih tidak valid.');
            }

            // 2. Cek apakah ada kursi yang sudah terisi pada jadwal ini.
            $takenIds = BookingSeat::where('showtime_id', $showtime->id)
                ->whereIn('seat_id', $seatIds)
                ->pluck('seat_id')
                ->all();

            if (! empty($takenIds)) {
                $codes = Seat::whereIn('id', $takenIds)->pluck('seat_code')->implode(', ');
                throw new RuntimeException("Kursi {$codes} sudah dibooking oleh orang lain. Silakan pilih kursi lain.");
            }

            // 3. Hitung harga. Harga sebuah kursi = harga jadwal + tambahan sesuai tipe kursi.
            $subtotal = 0;
            foreach ($seats as $seat) {
                $subtotal += $showtime->price + $seat->price_modifier;
            }

            // 4. Hitung diskon promo (kalau kode promo valid).
            $promo = $this->promoService->findUsablePromo($promoCode, $subtotal);
            $discount = $this->promoService->calculateDiscount($promo, $subtotal);

            // 5. Total akhir yang harus dibayar user.
            $total = max(0, $subtotal - $discount + self::SERVICE_FEE);

            // 6. Simpan transaksi (status awal: PENDING = menunggu verifikasi kasir).
            $booking = Booking::create([
                'booking_code' => Booking::generateCode(),
                'user_id' => $user->id,
                'showtime_id' => $showtime->id,
                'promo_id' => $promo?->id,
                'total_seats' => $seats->count(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'service_fee' => self::SERVICE_FEE,
                'total' => $total,
                'status' => 'pending',
                'note' => $note,
            ]);

            // 7. Simpan detail kursi yang dipesan.
            foreach ($seats as $seat) {
                BookingSeat::create([
                    'booking_id' => $booking->id,
                    'showtime_id' => $showtime->id,
                    'seat_id' => $seat->id,
                    'price' => $showtime->price + $seat->price_modifier,
                ]);
            }

            // 8. Tambah kuota promo yang terpakai.
            if ($promo) {
                $this->promoService->incrementUsage($promo);
            }

            return $booking->load(['bookingSeats.seat', 'showtime.movie', 'promo']);
        });
    }

    /**
     * Kasir memverifikasi pembayaran -> status berubah dari PENDING menjadi PAID
     * dan tiket otomatis diterbitkan.
     */
    public function verifyPayment(Booking $booking): Booking
    {
        if (! $booking->isPending()) {
            throw new RuntimeException('Transaksi ini sudah diverifikasi sebelumnya.');
        }

        return DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            // Tandai pembayaran terakhir sebagai berhasil.
            $payment = $booking->payments()->latest()->first();

            // Kalau user belum mengirim data pembayaran, buat satu baris otomatis
            // (misalnya transaksi dibayar langsung di kasir).
            if (! $payment) {
                $payment = Payment::create([
                    'booking_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'method' => $booking->payment_method ?? 'cash',
                    'amount' => $booking->total,
                    'status' => 'success',
                    'paid_at' => now(),
                ]);
            } else {
                $payment->update([
                    'status' => 'success',
                    'paid_at' => $payment->paid_at ?? now(),
                ]);
            }

            // Terbitkan satu tiket untuk setiap kursi yang dipesan.
            $this->issueTickets($booking->fresh());

            return $booking->fresh();
        });
    }

    /**
     * Menerbitkan e-ticket untuk setiap kursi pada sebuah transaksi.
     */
    public function issueTickets(Booking $booking): void
    {
        $booking->loadMissing(['bookingSeats.seat', 'showtime.movie']);

        foreach ($booking->bookingSeats as $bookingSeat) {
            Ticket::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'ticket_code' => Ticket::generateCode(),
                'seat_code' => $bookingSeat->seat->seat_code,
                'movie_title' => $booking->showtime->movie->title,
                'showtime_at' => $booking->showtime->starts_at,
                'price' => $bookingSeat->price,
                'status' => 'issued',
                'issued_at' => now(),
            ]);
        }
    }

    /**
     * Membatalkan transaksi.
     *
     * Kursi yang dibatalkan langsung dilepas supaya bisa dibooking orang lain,
     * dan tiket yang sudah terbit ditandai void (tidak berlaku).
     */
    public function cancelBooking(Booking $booking, ?string $reason = null): Booking
    {
        if (! $booking->isCancellable()) {
            throw new RuntimeException('Transaksi ini sudah tidak bisa dibatalkan.');
        }

        return DB::transaction(function () use ($booking, $reason) {
            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'note' => $reason ? $booking->note.' | Alasan pembatalan: '.$reason : $booking->note,
            ]);

            // Lepas kursi supaya bisa dibooking lagi.
            $booking->bookingSeats()->delete();

            // Batalkan tiket yang sudah terbit.
            $booking->tickets()->update(['status' => 'void']);

            return $booking->fresh();
        });
    }

    /**
     * Menandai tiket sudah dipakai (saat penonton check-in di studio).
     */
    public function useTicket(Ticket $ticket): void
    {
        if ($ticket->status !== 'issued') {
            throw new RuntimeException('Tiket ini tidak bisa digunakan.');
        }

        $ticket->update(['status' => 'used']);

        // Kalau semua tiket dalam satu transaksi sudah dipakai, tandai transaksinya.
        $booking = $ticket->booking;
        if ($booking && $booking->tickets()->where('status', '!=', 'used')->count() === 0) {
            $booking->update(['status' => 'confirmed', 'confirmed_at' => now()]);
        }
    }

    /**
     * Menghapus file bukti pembayaran dari Storage.
     */
    public function deleteProof(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
