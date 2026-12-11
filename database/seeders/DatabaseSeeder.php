<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder utama.
 *
 * Urutan penting:
 * 1. Genre & User  -> data dasar
 * 2. Studio        -> butuh User? tidak, tapi butuh Genre tidak juga
 * 3. Movie        -> butuh Genre (relasi Many-to-Many)
 * 4. Showtime     -> butuh Movie & Studio
 * 5. Promo        -> data mandiri
 * 6. Booking      -> butuh User, Showtime, Promo (semua di atas)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            GenreSeeder::class,
            UserSeeder::class,
            StudioSeeder::class,
            MovieSeeder::class,
            ShowtimeSeeder::class,
            PromoSeeder::class,
            ReviewSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
