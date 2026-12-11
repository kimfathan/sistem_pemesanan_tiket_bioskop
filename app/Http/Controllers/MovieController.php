<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller halaman film (publik).
 */
class MovieController extends Controller
{
    /**
     * Daftar film yang sedang tayang.
     * Bisa difilter berdasarkan pencarian kata kunci dan genre.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $genreId = $request->query('genre');

        $query = Movie::with('genres')
            ->withAvg('reviews', 'rating') // nilai rata-rata dari ulasan
            ->where('status', 'playing');

        // Filter berdasarkan kata kunci judul.
        if ($search) {
            $query->where('title', 'like', '%'.$search.'%');
        }

        // Filter berdasarkan genre (relasi Many-to-Many).
        if ($genreId) {
            $query->whereHas('genres', fn ($q) => $q->where('genres.id', $genreId));
        }

        $movies = $query->orderBy('is_featured', 'desc')->orderBy('rating', 'desc')->paginate(9);

        $genres = Genre::withCount('movies')->orderBy('name')->get();

        return view('movies.index', [
            'movies' => $movies,
            'genres' => $genres,
            'search' => $search,
            'genreId' => $genreId,
        ]);
    }

    /**
     * Detail film. URL memakai slug, contoh: /movies/interstellar.
     */
    public function show(string $slug): View
    {
        $movie = Movie::with(['genres', 'reviews.user', 'showtimes.studio'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Reviews 5 orang terakhir untuk ditampilkan.
        $reviews = $movie->reviews()->with('user')->latest()->limit(5)->get();

        return view('movies.show', [
            'movie' => $movie,
            'reviews' => $reviews,
        ]);
    }
}
