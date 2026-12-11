<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShowtimeRequest;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Studio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller pengelolaan Jadwal Tayang (khusus ADMIN).
 */
class ManageShowtimeController extends Controller
{
    public function index(Request $request): View
    {
        $showtimes = Showtime::with(['movie', 'studio'])
            ->when($request->query('movie'), fn ($q, $movieId) => $q->where('movie_id', $movieId))
            ->orderBy('starts_at')
            ->get();

        return view('dashboard.showtimes.index', [
            'showtimes' => $showtimes,
            'movies' => Movie::where('status', 'playing')->orderBy('title')->get(),
        ]);
    }

    public function create(): View
    {
        return view('dashboard.showtimes.form', [
            'showtime' => new Showtime,
            'movies' => Movie::where('status', 'playing')->orderBy('title')->get(),
            'studios' => Studio::orderBy('name')->get(),
        ]);
    }

    public function store(ShowtimeRequest $request): RedirectResponse
    {
        Showtime::create($request->validated());

        return redirect()->route('admin.showtimes.index')->with('success', 'Jadwal tayang berhasil ditambahkan.');
    }

    public function edit(Showtime $showtime): View
    {
        return view('dashboard.showtimes.form', [
            'showtime' => $showtime,
            'movies' => Movie::where('status', 'playing')->orderBy('title')->get(),
            'studios' => Studio::orderBy('name')->get(),
        ]);
    }

    public function update(ShowtimeRequest $request, Showtime $showtime): RedirectResponse
    {
        $showtime->update($request->validated());

        return redirect()->route('admin.showtimes.index')->with('success', 'Jadwal tayang berhasil diperbarui.');
    }

    public function destroy(Showtime $showtime): RedirectResponse
    {
        $showtime->delete();

        return redirect()->route('admin.showtimes.index')->with('success', 'Jadwal tayang berhasil dihapus.');
    }
}
