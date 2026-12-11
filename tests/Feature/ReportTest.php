<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian halaman laporan dan pengunduhannya (PDF & Excel).
 */
class ReportTest extends TestCase
{
    use RefreshDatabase;

    private function buatBooking(User $user, string $status = 'paid'): Booking
    {
        $movie = Movie::firstOrCreate(
            ['slug' => 'film-laporan'],
            ['title' => 'Film Laporan', 'price' => 50000]
        );
        $studio = Studio::firstOrCreate(
            ['code' => 'L1'],
            ['name' => 'Studio L', 'total_rows' => 1, 'total_seats' => 2]
        );
        $showtime = Showtime::create([
            'movie_id' => $movie->id,
            'studio_id' => $studio->id,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHours(2),
            'price' => 50000,
        ]);

        return Booking::create([
            'booking_code' => Booking::generateCode(),
            'user_id' => $user->id,
            'showtime_id' => $showtime->id,
            'total_seats' => 2,
            'subtotal' => 100000,
            'discount' => 0,
            'service_fee' => 3000,
            'total' => 103000,
            'status' => $status,
            'payment_method' => 'qris',
        ]);
    }

    /** Halaman laporan hanya bisa dibuka staf. */
    public function test_halaman_laporan_hanya_untuk_staf(): void
    {
        $penonton = User::factory()->penonton()->create();

        $this->actingAs($penonton)->get(route('admin.reports.index'))->assertForbidden();
    }

    /** Kasir bisa membuka laporan dan melihat ringkasan. */
    public function test_kasir_bisa_membuka_laporan(): void
    {
        $kasir = User::factory()->kasir()->create();
        $this->buatBooking($kasir);

        $response = $this->actingAs($kasir)->get(route('admin.reports.index'));

        $response->assertStatus(200);
        $response->assertSee('Film Laporan', false);
    }

    /** Filter status menyaring data yang ditampilkan. */
    public function test_laporan_dapat_difilter_status(): void
    {
        $kasir = User::factory()->kasir()->create();
        $user = User::factory()->penonton()->create();

        $this->buatBooking($user, 'paid');
        $this->buatBooking($user, 'cancelled');

        $response = $this->actingAs($kasir)->get(route('admin.reports.index', ['status' => 'cancelled']));

        $response->assertStatus(200);
        $this->assertSame(1, Booking::filter(['status' => 'cancelled'])->count());
    }

    /** Unduh laporan Excel (CSV). */
    public function test_bisa_mengunduh_laporan_excel(): void
    {
        $kasir = User::factory()->kasir()->create();
        $this->buatBooking($kasir);

        $response = $this->actingAs($kasir)->get(route('admin.reports.excel'));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    /** Unduh laporan PDF. */
    public function test_bisa_mengunduh_laporan_pdf(): void
    {
        $kasir = User::factory()->kasir()->create();
        $this->buatBooking($kasir);

        $response = $this->actingAs($kasir)->get(route('admin.reports.pdf'));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }
}
