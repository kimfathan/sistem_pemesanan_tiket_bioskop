<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeder untuk data Genre (jenis film).
 */
class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Action', 'Adventure', 'Animation', 'Comedy', 'Drama',
            'Fantasy', 'Horror', 'Sci-Fi', 'Thriller', 'Romance',
        ];

        foreach ($genres as $name) {
            Genre::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}
