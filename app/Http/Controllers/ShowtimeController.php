<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller halaman Jadwal Tayang (publik).
 */
class ShowtimeController extends Controller
{
    /**
     * Menampilkan seluruh jadwal tayang.
     * Bisa difilter berdasarkan tanggal dan film.
     */
    public function index(Request $request): View
    {
        $date = $request->query('date', today()->toDateString());
        $movieId = $request->query('movie');

        $query = Showtime::with(['movie', 'studio'])
            ->whereDate('starts_at', $date)
            ->where('status', '!=', 'cancelled')
            ->orderBy('starts_at');

        if ($movieId) {
            $query->where('movie_id', $movieId);
        }

        $showtimes = $query->get();

        // Daftar tanggal yang punya jadwal (untuk tab pilihan tanggal).
        $dates = Showtime::selectRaw('DATE(starts_at) as tanggal, COUNT(*) as jumlah')
            ->where('starts_at', '>=', now())
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->limit(7)
            ->get();

        $movies = Movie::where('status', 'playing')->orderBy('title')->get();

        return view('showtimes.index', [
            'showtimes' => $showtimes,
            'dates' => $dates,
            'movies' => $movies,
            'date' => $date,
            'movieId' => $movieId,
        ]);
    }
}
