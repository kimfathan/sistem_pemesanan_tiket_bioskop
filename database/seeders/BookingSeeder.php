<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Payment;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk data transaksi (Booking, Payment, Ticket).
 *
 * Seeding ini membuat contoh transaksi dengan berbagai status supaya
 * semua fitur (verifikasi kasir, laporan, tiket) bisa langsung dicoba.
 */
class BookingSeeder extends Seeder
{
    public function __construct(
        private readonly BookingService $bookingService,
    ) {}

    public function run(): void
    {
        $penonton = User::where('role', 'penonton')->get();
        $showtimes = Showtime::with('movie')->upcoming()->orderBy('starts_at')->take(10)->get();

        if ($penonton->isEmpty() || $showtimes->isEmpty()) {
            return;
        }

        // Daftar status transaksi yang ingin dibuat (beserta cara pembayaran).
        $rencana = [
            ['pending', 'qris'],
            ['pending', 'bank_transfer'],
            ['pending', 'cash'],
            ['paid', 'qris'],
            ['paid', 'bank_transfer'],
            ['paid', 'cash'],
            ['confirmed', 'qris'],
            ['confirmed', 'bank_transfer'],
            ['cancelled', 'qris'],
        ];

        foreach ($rencana as $index => [$status, $method]) {
            $user = $penonton[$index % $penonton->count()];
            $showtime = $showtimes[$index % $showtimes->count()];

            $seatIds = $this->ambilKursiKosong($showtime, 2);

            if (empty($seatIds)) {
                continue;
            }

            $booking = $this->bookingService->createBooking(
                user: $user,
                showtime: $showtime,
                seatIds: $seatIds,
                promoCode: $index % 3 === 0 ? 'HEMAT10' : null,
            );

            // Catat metode pembayarannya (data pembayaran dikirim user di langkah pembayaran).
            $booking->update(['payment_method' => $method]);
            $booking->payments()->create([
                'user_id' => $user->id,
                'method' => $method,
                'amount' => $booking->total,
                'status' => $status === 'pending' ? 'pending' : 'success',
                'reference' => 'SEED-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'paid_at' => $status === 'pending' ? null : now(),
            ]);

            // Samakan dengan status yang direncanakan.
            match ($status) {
                'paid', 'confirmed' => $this->bookingService->verifyPayment($booking),
                'cancelled' => $this->bookingService->cancelBooking($booking, 'Dibatalkan oleh pengguna'),
                default => null,
            };

            // Transaksi yang sudah dibayar lalu dipakai tiketnya -> status "confirmed".
            if ($status === 'confirmed') {
                foreach ($booking->fresh()->tickets as $ticket) {
                    $this->bookingService->useTicket($ticket);
                }
            }
        }

        // Tambahkan satu transaksi lama (bulan lalu) supaya laporan ada data periode lama.
        $this->bookingLama($penonton->first(), $showtimes->first());
    }

    /**
     * Mengambil beberapa id kursi yang belum terisi pada sebuah jadwal.
     */
    private function ambilKursiKosong(Showtime $showtime, int $jumlah): array
    {
        $terisi = BookingSeat::where('showtime_id', $showtime->id)->pluck('seat_id')->all();

        $kursi = Seat::where('studio_id', $showtime->studio_id)
            ->whereNotIn('id', $terisi)
            ->orderBy('row_label')
            ->orderBy('number')
            ->limit($jumlah)
            ->pluck('id')
            ->all();

        return $kursi;
    }

    /**
     * Membuat satu transaksi lama (tanggal 45 hari yang lalu) untuk data laporan.
     */
    private function bookingLama(User $user, Showtime $showtime): void
    {
        $seatIds = $this->ambilKursiKosong($showtime, 1);

        if (empty($seatIds)) {
            return;
        }

        $booking = $this->bookingService->createBooking(
            user: $user,
            showtime: $showtime,
            seatIds: $seatIds,
        );

        $booking->update(['payment_method' => 'qris']);
        $booking->payments()->create([
            'user_id' => $user->id,
            'method' => 'qris',
            'amount' => $booking->total,
            'status' => 'success',
            'reference' => 'SEED-LAMA',
            'paid_at' => now(),
        ]);

        $this->bookingService->verifyPayment($booking);

        // Ubah tanggal transaksi & pembayaran ke 45 hari yang lalu.
        $lama = now()->subDays(45);

        Booking::whereKey($booking->id)->update(['created_at' => $lama, 'updated_at' => $lama]);
        Payment::where('booking_id', $booking->id)->update(['created_at' => $lama, 'updated_at' => $lama]);
        Ticket::where('booking_id', $booking->id)->update(['created_at' => $lama, 'updated_at' => $lama]);
    }
}
