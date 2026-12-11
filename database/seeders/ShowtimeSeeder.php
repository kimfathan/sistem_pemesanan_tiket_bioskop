<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Studio;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk Jadwal Tayang.
 *
 * Membuat jadwal tayang untuk 7 hari ke depan pada jam 12:00, 15:00, 18:00, dan 21:00.
 */
class ShowtimeSeeder extends Seeder
{
    public function run(): void
    {
        $movies = Movie::where('status', 'playing')->get();
        $studios = Studio::orderBy('id')->get();

        if ($movies->isEmpty() || $studios->isEmpty()) {
            return;
        }

        $jamTayang = [12, 15, 18, 21];
        $studioIndex = 0;

        foreach ($movies as $movie) {
            for ($hari = 0; $hari < 7; $hari++) {
                foreach ($jamTayang as $jam) {
                    // Bagi studio secara bergantian agar semua studio terpakai.
                    $studio = $studios[$studioIndex % $studios->count()];
                    $studioIndex++;

                    $startsAt = now()->addDays($hari)->setTime($jam, 0);
                    // Durasi film + 30 menit jeda untuk membersihkan studio.
                    $endsAt = $startsAt->copy()->addMinutes($movie->duration_minutes + 30);

                    // Jangan buat jadwal yang sudah lewat (untuk hari ini).
                    if ($startsAt->isPast()) {
                        continue;
                    }

                    // Hindari jadwal ganda di studio yang sama pada jam yang sama.
                    $exists = Showtime::where('studio_id', $studio->id)
                        ->whereDate('starts_at', $startsAt->toDateString())
                        ->whereTime('starts_at', $startsAt->toTimeString())
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    Showtime::create([
                        'movie_id' => $movie->id,
                        'studio_id' => $studio->id,
                        'starts_at' => $startsAt,
                        'ends_at' => $endsAt,
                        'price' => $movie->price,
                        'status' => 'scheduled',
                    ]);
                }
            }
        }
    }
}
