<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieRequest;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Controller pengelolaan data Film (khusus ADMIN).
 *
 * Policy Movie otomatis dipakai oleh authorize() untuk memeriksa
 * apakah user yang sedang login berhak menambah / mengubah film.
 */
class ManageMovieController extends Controller
{
    /** Daftar film (termasuk yang di-soft-delete). */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $movies = Movie::with('genres')
            ->when($search, fn ($q) => $q->where('title', 'like', '%'.$search.'%'))
            ->latest()
            ->get();

        return view('dashboard.movies.index', ['movies' => $movies, 'search' => $search]);
    }

    /** Formulir tambah film. */
    public function create(): View
    {
        $this->authorize('create', Movie::class);

        return view('dashboard.movies.form', [
            'movie' => new Movie,
            'genres' => Genre::orderBy('name')->get(),
            'selectedGenres' => [],
        ]);
    }

    /** Menyimpan film baru. */
    public function store(MovieRequest $request): RedirectResponse
    {
        $this->authorize('create', Movie::class);

        $data = $request->movieData();

        // Simpan file poster ke Laravel Storage (disk "public").
        if ($request->hasFile('poster')) {
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $movie = Movie::create($data);

        // Hubungkan film dengan genre (relasi Many-to-Many).
        $movie->genres()->sync($request->genreIds());

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil ditambahkan.');
    }

    /** Formulir ubah film. */
    public function edit(Movie $movie): View
    {
        $this->authorize('update', $movie);

        return view('dashboard.movies.form', [
            'movie' => $movie,
            'genres' => Genre::orderBy('name')->get(),
            'selectedGenres' => $movie->genres->pluck('id')->all(),
        ]);
    }

    /** Menyimpan perubahan data film. */
    public function update(MovieRequest $request, Movie $movie): RedirectResponse
    {
        $this->authorize('update', $movie);

        $data = $request->movieData();

        // Kalau ada poster baru, hapus poster lama lalu simpan yang baru.
        if ($request->hasFile('poster')) {
            if ($movie->poster_path) {
                Storage::disk('public')->delete($movie->poster_path);
            }
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $movie->update($data);
        $movie->genres()->sync($request->genreIds());

        return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil diperbarui.');
    }

    /**
     * Menghapus film.
     *
     * Memakai SoftDeletes, jadi datanya tidak benar-benar hilang dari database
     * dan masih bisa dipulihkan.
     */
    public function destroy(Movie $movie): RedirectResponse
    {
        $this->authorize('delete', $movie);

        $movie->delete();

        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dihapus (soft delete).');
    }

    /** Memulihkan film yang sebelumnya dihapus. */
    public function restore(int $id): RedirectResponse
    {
        $this->authorize('create', Movie::class);

        Movie::withTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Film berhasil dipulihkan.');
    }
}
