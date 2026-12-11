<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Promo;
use App\Models\Showtime;
use Illuminate\View\View;

/**
 * Controller halaman depan (publik).
 */
class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama:
     * - Film yang sedang tayang
     * - Film unggulan (banner)
     * - Jadwal tayang terdekat
     * - Promo aktif
     */
    public function index(): View
    {
        // with('genres') = Eager Loading, supaya tidak terjadi N+1 Query
        // (satu query untuk semua film + satu query untuk semua genre-nya).
        $movies = Movie::with('genres')
            ->where('status', 'playing')
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->limit(8)
            ->get();

        $featured = $movies->firstWhere('is_featured', true) ?? $movies->first();

        $upcomingShowtimes = Showtime::with(['movie', 'studio'])
            ->upcoming()
            ->orderBy('starts_at')
            ->limit(6)
            ->get();

        $promos = Promo::where('is_active', true)
            ->whereDate('starts_at', '<=', today())
            ->whereDate('ends_at', '>=', today())
            ->limit(3)
            ->get();

        return view('home', [
            'movies' => $movies,
            'featured' => $featured,
            'upcomingShowtimes' => $upcomingShowtimes,
            'promos' => $promos,
        ]);
    }
}
