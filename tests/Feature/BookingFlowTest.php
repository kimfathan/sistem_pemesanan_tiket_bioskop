<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Promo;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian alur transaksi tiket:
 * penonton memesan -> kasir memverifikasi -> tiket terbit.
 */
class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private function buatJadwal(int $jumlahKursi = 4): Showtime
    {
        $movie = Movie::create([
            'title' => 'Film Uji',
            'slug' => 'film-uji',
            'price' => 40000,
            'status' => 'playing',
        ]);

        $studio = Studio::create([
            'name' => 'Studio Uji',
            'code' => 'U1',
            'total_rows' => 1,
            'total_seats' => $jumlahKursi,
        ]);

        for ($i = 1; $i <= $jumlahKursi; $i++) {
            Seat::create([
                'studio_id' => $studio->id,
                'row_label' => 'A',
                'number' => $i,
                'seat_code' => 'U1A'.$i,
                'type' => 'regular',
                'price_modifier' => 0,
            ]);
        }

        return Showtime::create([
            'movie_id' => $movie->id,
            'studio_id' => $studio->id,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHours(2),
            'price' => 40000,
            'status' => 'scheduled',
        ]);
    }

    /** Penonton bisa membuat transaksi danSTATUS-nya "pending". */
    public function test_penonton_bisa_memesan_tiket(): void
    {
        $showtime = $this->buatJadwal();
        $user = User::factory()->penonton()->create();
        $seatId = Seat::where('studio_id', $showtime->studio_id)->first()->id;

        $response = $this->actingAs($user)->post(route('booking.store'), [
            'showtime_id' => $showtime->id,
            'seats' => [$seatId],
        ]);

        $response->assertRedirect();

        $booking = Booking::first();
        $this->assertNotNull($booking);
        $this->assertSame('pending', $booking->status);
        $this->assertSame(1, $booking->total_seats);
    }

    /** Kursi yang sudah dibooking tidak bisa dibooking dua kali. */
    public function test_kursi_yang_sudah_terisi_tidak_bisa_dibooking_lagi(): void
    {
        $showtime = $this->buatJadwal();
        $user = User::factory()->penonton()->create();
        $seatId = Seat::where('studio_id', $showtime->studio_id)->first()->id;

        $this->actingAs($user)->post(route('booking.store'), [
            'showtime_id' => $showtime->id,
            'seats' => [$seatId],
        ]);

        $userLain = User::factory()->penonton()->create();

        $this->actingAs($userLain)->post(route('booking.store'), [
            'showtime_id' => $showtime->id,
            'seats' => [$seatId],
        ])->assertSessionHas('error');

        $this->assertSame(1, Booking::count());
    }

    /** Kasir memverifikasi pembayaran -> status "paid" dan tiket terbit. */
    public function test_kasir_memverifikasi_pembayaran_dan_tiket_terbit(): void
    {
        $showtime = $this->buatJadwal();
        $user = User::factory()->penonton()->create();
        $kasir = User::factory()->kasir()->create();
        $seatId = Seat::where('studio_id', $showtime->studio_id)->first()->id;

        $this->actingAs($user)->post(route('booking.store'), [
            'showtime_id' => $showtime->id,
            'seats' => [$seatId],
        ]);

        $booking = Booking::first();

        $this->actingAs($kasir)->post(route('admin.orders.verify', $booking->id))->assertRedirect();

        $this->assertSame('paid', $booking->fresh()->status);
        $this->assertSame(1, Ticket::where('booking_id', $booking->id)->count());
    }

    /** Membatalkan transaksi akan melepas kursinya. */
    public function test_membatalkan_transaksi_melepas_kursi(): void
    {
        $showtime = $this->buatJadwal();
        $user = User::factory()->penonton()->create();
        $seatId = Seat::where('studio_id', $showtime->studio_id)->first()->id;

        $this->actingAs($user)->post(route('booking.store'), [
            'showtime_id' => $showtime->id,
            'seats' => [$seatId],
        ]);

        $booking = Booking::first();

        $this->actingAs($user)->post(route('booking.cancel', $booking->id))->assertRedirect();

        $this->assertSame('cancelled', $booking->fresh()->status);
        $this->assertSame(0, $booking->bookingSeats()->count());
    }

    /** Promo yang valid mengurangi total pembayaran. */
    public function test_promo_valid_memberikan_diskon(): void
    {
        $showtime = $this->buatJadwal();
        $user = User::factory()->penonton()->create();
        $seatId = Seat::where('studio_id', $showtime->studio_id)->first()->id;

        Promo::create([
            'code' => 'DISKON10',
            'name' => 'Diskon 10',
            'discount_percent' => 10,
            'max_discount' => 100000,
            'min_total' => 0,
            'quota' => 10,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('booking.store'), [
            'showtime_id' => $showtime->id,
            'seats' => [$seatId],
            'promo_code' => 'DISKON10',
        ]);

        $booking = Booking::first();

        $this->assertSame(4000, $booking->discount); // 10% dari 40.000
        $this->assertSame(40000 + 3000 - 4000, $booking->total); // subtotal + biaya layanan - diskon
    }

    /** Kursi tidak valid akan ditolak oleh Form Request. */
    public function test_validasi_menolak_kursi_yang_tidak_ada(): void
    {
        $showtime = $this->buatJadwal();
        $user = User::factory()->penonton()->create();

        $this->actingAs($user)->post(route('booking.store'), [
            'showtime_id' => $showtime->id,
            'seats' => [9999],
        ])->assertSessionHasErrors('seats.0');

        $this->assertSame(0, Booking::count());
    }
}
