<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeder untuk data Film.
 *
 * Setiap film dihubungkan dengan beberapa genre (relasi Many-to-Many).
 */
class MovieSeeder extends Seeder
{
    public function run(): void
    {
        // Data film:
        // [judul, sutradara, pemeran, durasi(menit), rating, tgl rilis, harga, genres, unggulan]
        $movies = [
            ['Interstellar', 'Christopher Nolan', 'Matthew McConaughey, Anne Hathaway', 169, 9.5, '2014-11-07', 45000, ['Sci-Fi', 'Drama', 'Adventure'], true],
            ['Kimetsu no Yaiba: Infinity Castle', 'Tatsuya Yoshihara', 'Natsuki Hanae, Akari Kito', 110, 9.0, '2025-07-18', 35000, ['Animation', 'Action', 'Fantasy'], true],
            ['Dune: Part Two', 'Denis Villeneuve', 'Timothee Chalamet, Zendaya', 166, 8.8, '2024-03-01', 50000, ['Sci-Fi', 'Adventure', 'Drama'], false],
            ['Avengers: Endgame', 'Anthony dan Joe Russo', 'Robert Downey Jr., Chris Evans', 181, 8.4, '2019-04-26', 55000, ['Action', 'Adventure', 'Sci-Fi'], false],
            ['The Super Mario Galaxy Movie', 'Aaron Horvath, Michael Jelenic', 'Chris Pratt, Anya Taylor-Joy', 94, 7.9, '2025-04-03', 40000, ['Animation', 'Comedy', 'Adventure'], false],
            ['Inception', 'Christopher Nolan', 'Leonardo DiCaprio, Joseph Gordon-Levitt', 148, 8.8, '2010-07-16', 45000, ['Sci-Fi', 'Thriller', 'Action'], false],
            ['Oppenheimer', 'Christopher Nolan', 'Cillian Murphy, Emily Blunt', 180, 8.6, '2023-07-21', 50000, ['Drama', 'Thriller'], false],
            ['Inside Out 2', 'Kelsey Mann', 'Amy Poehler, Maya Hawke', 96, 7.6, '2024-06-14', 38000, ['Animation', 'Comedy', 'Drama'], false],
            ['Joker: Folie a Deux', 'Todd Phillips', 'Joaquin Phoenix, Lady Gaga', 138, 5.2, '2024-10-04', 42000, ['Drama', 'Thriller', 'Horror'], false],
            ['Deadpool and Wolverine', 'Sean Levy', 'Ryan Reynolds, Hugh Jackman', 128, 7.6, '2024-07-26', 48000, ['Action', 'Comedy', 'Sci-Fi'], false],
        ];

        foreach ($movies as [$title, $director, $cast, $duration, $rating, $releaseDate, $price, $genreNames, $featured]) {
            $movie = Movie::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'synopsis' => $this->synopsis($title),
                    'director' => $director,
                    'cast' => $cast,
                    'duration_minutes' => $duration,
                    'rating' => $rating,
                    'release_date' => $releaseDate,
                    'poster_path' => 'images/movies/'.Str::slug($title).'.svg',
                    'trailer_url' => null,
                    'price' => $price,
                    'status' => 'playing',
                    'is_featured' => $featured,
                ]
            );

            // Hubungkan film dengan genre (Many-to-Many).
            $genreIds = Genre::whereIn('name', $genreNames)->pluck('id')->all();
            $movie->genres()->sync($genreIds);
        }
    }

    /**
     * Sinopsis singkat untuk setiap film.
     */
    private function synopsis(string $title): string
    {
        $sinopsis = [
            'Interstellar' => 'Ketika Bumi tidak dapat dihuni lagi, seorang pilot dan tim peneliti dikirim mencari planet baru yang bisa ditempati manusia.',
            'Kimetsu no Yaiba: Infinity Castle' => 'Tanjiro dan para teman melintasi Benteng Infinity untuk mengalahkan musuh terkuat yang pernah ada.',
            'Dune: Part Two' => 'Paul Atreides bergabung dengan Fremen untuk membalas dendam kepada keluarga yang menghancurkan suyo.',
            'Avengers: Endgame' => 'Para Avengers melakukan perjalanan ke masa lalu untuk mengubah nasib mereka dan dunia.',
            'The Super Mario Galaxy Movie' => 'Mario dan Luigi melakukan perjalanan ke galaksi untuk menyelamatkan Princess Peach.',
            'Inception' => 'Seorang pembobol dreams bekerja mencuri rahasia dari dalam pikiran orang.',
            'Oppenheimer' => 'Kisah fisikawan J. Robert Oppenheimer dan perannya dalam menciptakan bom nuklir.',
            'Inside Out 2' => 'Riley tumbuh dewasa dan perasaannya mengalami krisi di dalam kantor kepalanya.',
            'Joker: Folie a Deux' => 'Arthur Fleck dibawa ke pusat psikiatri Gotham dan bertemu dengan Lee Quinzel.',
            'Deadpool and Wolverine' => 'Deadpool merekrut Wolverine untuk menyelamatkan semesta dari ancaman besar.',
        ];

        return $sinopsis[$title] ?? "Film $title sedang tayang di bioskop.";
    }
}
