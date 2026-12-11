<?php

namespace Database\Seeders;

use App\Models\Studio;
use App\Services\StudioService;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk data Studio (ruangan bioskop) beserta kursinya.
 */
class StudioSeeder extends Seeder
{
    public function __construct(
        private readonly StudioService $studioService,
    ) {}

    public function run(): void
    {
        // Data studio: [nama, kode, jumlah baris, kursi per baris]
        $studios = [
            ['Studio 1', 'S1', 6, 8], // 48 kursi
            ['Studio 2', 'S2', 5, 6], // 30 kursi
            ['Studio 3', 'S3', 4, 6], // 24 kursi
        ];

        foreach ($studios as [$name, $code, $rows, $seatsPerRow]) {
            // Kalau studio dengan kode ini sudah ada, lewati (agar tidak duplikat).
            if (Studio::where('code', $code)->exists()) {
                continue;
            }

            $this->studioService->createStudio($name, $code, $rows, $seatsPerRow);
        }
    }
}
