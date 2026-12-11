<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

/**
 * Policy Booking.
 *
 * Policy mengatur siapa boleh melihat / mengubah transaksi tertentu.
 * Ini yang mencegah user mengutak-atik ID di URL untuk melihat transaksi orang lain.
 */
class BookingPolicy
{
    /** Admin & kasir boleh melihat semua transaksi. */
    public function viewAny(User $user): bool
    {
        return $user->isStaf();
    }

    /** User hanya boleh melihat transaksinya sendiri. */
    public function view(User $user, Booking $booking): bool
    {
        return $user->isStaf() || $booking->user_id === $user->id;
    }

    /** Pembatalan transaksi hanya oleh pemilik transaksi atau staf. */
    public function cancel(User $user, Booking $booking): bool
    {
        return $user->isStaf() || $booking->user_id === $user->id;
    }

    /** Verifikasi pembayaran hanya boleh dilakukan kasir/admin. */
    public function verify(User $user, Booking $booking): bool
    {
        return $user->isStaf();
    }

    /** Menghapus transaksi hanya admin. */
    public function delete(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }
}
