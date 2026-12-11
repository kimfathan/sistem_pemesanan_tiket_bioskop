<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian paling dasar: aplikasi bisa dijalankan dan halaman utama terbuka.
 */
class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /** Halaman daftar film, jadwal, promo, dan kontak juga harus terbuka. */
    public function test_halaman_publik_dapat_diakses(): void
    {
        $this->get('/movies')->assertStatus(200);
        $this->get('/schedule')->assertStatus(200);
        $this->get('/promo')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
    }
}
