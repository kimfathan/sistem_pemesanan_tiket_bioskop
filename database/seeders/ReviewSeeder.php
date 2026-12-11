<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk ulasan (review) film oleh penonton.
 */
class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $penonton = User::where('role', 'penonton')->get();
        $movies = Movie::orderBy('id')->get();

        if ($penonton->isEmpty() || $movies->isEmpty()) {
            return;
        }

        $ulasan = [
            ['Filmnya bagus sekali, suasananya terasa immersive banget!', 5],
            ['Alur ceritanya cepat sekali, tapi acting-nya memukau.', 4],
            ['Mantap! Recommend banget buat nonton di akhir pekan.', 5],
            ['Visual-nya keren, tapi jam tayangnya agak lambat.', 4],
            ['Worth it. Tiket cheap, kualitas suaranya bagus.', 5],
            ['Agak biasa, tapi tetap worth it untuk ditonton.', 3],
        ];

        foreach ($movies as $movieIndex => $movie) {
            // Setiap film getting 2 ulasan dari penonton yang berbeda.
            for ($i = 0; $i < 2; $i++) {
                $user = $penonton[($movieIndex + $i) % $penonton->count()];
                [$comment, $rating] = $ulasan[($movieIndex * 2 + $i) % count($ulasan)];

                Review::updateOrCreate(
                    ['user_id' => $user->id, 'movie_id' => $movie->id],
                    ['rating' => $rating, 'comment' => $comment]
                );
            }
        }
    }
}
