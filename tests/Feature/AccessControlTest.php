<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian keamanan aplikasi:
 * - middleware role membatasi halaman dashboard
 * - policy mencegah user mengakses data milik user lain
 */
class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private function buatBooking(User $user): Booking
    {
        $movie = Movie::create(['title' => 'Film Policy', 'slug' => 'film-policy', 'price' => 30000]);
        $studio = Studio::create(['name' => 'Studio P', 'code' => 'P1', 'total_rows' => 1, 'total_seats' => 2]);

        $showtime = Showtime::create([
            'movie_id' => $movie->id,
            'studio_id' => $studio->id,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHours(2),
            'price' => 30000,
        ]);

        $booking = Booking::create([
            'booking_code' => Booking::generateCode(),
            'user_id' => $user->id,
            'showtime_id' => $showtime->id,
            'total_seats' => 1,
            'subtotal' => 30000,
            'total' => 30000,
            'status' => 'pending',
        ]);

        return $booking;
    }

    /** Pengunjung yang belum login akan diarahkan ke halaman login. */
    public function test_guest_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    /** Penonton tidak boleh membuka halaman dashboard admin/kasir. */
    public function test_penonton_tidak_bisa_membuka_dashboard(): void
    {
        $penonton = User::factory()->penonton()->create();

        $this->actingAs($penonton)->get(route('admin.dashboard'))->assertForbidden();
    }

    /** Penonton tidak boleh membuka halaman khusus admin (kelola film). */
    public function test_penonton_tidak_bisa_mengelola_film(): void
    {
        $penonton = User::factory()->penonton()->create();

        $this->actingAs($penonton)->get(route('admin.movies.create'))->assertForbidden();
    }

    /** Kasir boleh membuka dashboard, tetapi tidak boleh mengelola film. */
    public function test_kasir_bisa_dashboard_tapi_tidak_bisa_kelola_film(): void
    {
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($kasir)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($kasir)->get(route('admin.movies.create'))->assertForbidden();
    }

    /** Admin boleh membuka semua halaman pengelolaan. */
    public function test_admin_bisa_mengelola_semua_data(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.movies.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    }

    /** Penonton lain tidak boleh melihat detail transaksi orang lain. */
    public function test_penonton_tidak_bisa_melihat_transaksi_orang_lain(): void
    {
        $pemilik = User::factory()->penonton()->create();
        $orangLain = User::factory()->penonton()->create();
        $booking = $this->buatBooking($pemilik);

        $this->actingAs($orangLain)->get(route('booking.detail', $booking->id))->assertForbidden();
    }

    /** Penonton hanya boleh melihat transaksinya sendiri. */
    public function test_penonton_bisa_melihat_transaksi_sendiri(): void
    {
        $pemilik = User::factory()->penonton()->create();
        $booking = $this->buatBooking($pemilik);

        $this->actingAs($pemilik)->get(route('booking.detail', $booking->id))->assertOk();
    }

    /** Tiket milik orang lain tidak boleh dibuka. */
    public function test_tiket_orang_lain_tidak_bisa_dibuka(): void
    {
        $pemilik = User::factory()->penonton()->create();
        $orangLain = User::factory()->penonton()->create();
        $booking = $this->buatBooking($pemilik);

        $ticket = Ticket::create([
            'booking_id' => $booking->id,
            'user_id' => $pemilik->id,
            'ticket_code' => Ticket::generateCode(),
            'seat_code' => 'P1A1',
            'movie_title' => 'Film Policy',
            'showtime_at' => now()->addDay(),
            'price' => 30000,
            'status' => 'issued',
            'issued_at' => now(),
        ]);

        $this->actingAs($orangLain)->get(route('tickets.show', $ticket->id))->assertForbidden();
        $this->actingAs($pemilik)->get(route('tickets.show', $ticket->id))->assertOk();
    }
}
