<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

/**
 * Controller pengelolaan Tiket / Check-in (untuk KASIR & ADMIN).
 *
 * Petugas bioskop memindai (memasukkan) kode tiket untuk menandai tiket sudah dipakai.
 */
class TicketController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService,
    ) {}

    /**
     * Daftar tiket yang sudah terbit (untuk check-in).
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $tickets = Ticket::with(['user', 'booking.showtime.movie', 'booking.showtime.studio'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('ticket_code', 'like', '%'.$search.'%')
                        ->orWhere('seat_code', 'like', '%'.$search.'%')
                        ->orWhereHas('booking', fn ($b) => $b->where('booking_code', 'like', '%'.$search.'%'));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.tickets.index', ['tickets' => $tickets, 'search' => $search]);
    }

    /**
     * Menandai tiket sudah dipakai (check-in).
     */
    public function use(Ticket $ticket): RedirectResponse
    {
        $this->authorize('use', $ticket);

        try {
            $this->bookingService->useTicket($ticket);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Tiket berhasil di-check-in.');
    }
}
