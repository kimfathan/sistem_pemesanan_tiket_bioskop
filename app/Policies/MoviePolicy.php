<?php

namespace App\Policies;

use App\Models\Movie;
use App\Models\User;

/**
 * Policy Movie.
 *
 * Hanya admin yang boleh menambah / mengubah / menghapus data film.
 * Kasir dan penonton hanya bisa melihat.
 */
class MoviePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Movie $movie): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Movie $movie): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Movie $movie): bool
    {
        return $user->isAdmin();
    }
}
