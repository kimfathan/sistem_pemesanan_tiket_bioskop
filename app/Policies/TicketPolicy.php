<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

/**
 * Policy Ticket (e-ticket).
 */
class TicketPolicy
{
    /** Tiket hanya bisa dilihat oleh pemiliknya atau staf. */
    public function view(User $user, Ticket $ticket): bool
    {
        return $user->isStaf() || $ticket->user_id === $user->id;
    }

    /** Penukaran tiket (check-in) dilakukan kasir/admin. */
    public function use(User $user, Ticket $ticket): bool
    {
        return $user->isStaf();
    }
}
