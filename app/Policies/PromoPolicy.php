<?php

namespace App\Policies;

use App\Models\Promo;
use App\Models\User;

/**
 * Policy Promo.
 *
 * Hanya admin yang boleh mengelola promo. Semua user boleh melihat promo aktif.
 */
class PromoPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Promo $promo): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Promo $promo): bool
    {
        return $user->isAdmin();
    }
}
