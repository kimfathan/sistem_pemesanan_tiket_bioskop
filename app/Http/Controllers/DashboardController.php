<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Payment;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Dashboard untuk Admin & Kasir.
 *
 * Isi dashboard menyesuaikan dengan role:
 * - Admin  : ditambah kartu jumlah user, film, dan promo.
 * - Kasir  : fokus ke transaksi yang menunggu verifikasi.
 */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Statistik transaksi
        $totalBooking = Booking::count();
        $pendingBooking = Booking::where('status', 'pending')->count();
        $paidBooking = Booking::whereIn('status', ['paid', 'confirmed'])->count();
        $revenue = Booking::whereIn('status', ['paid', 'confirmed'])->sum('total');
        $todayBooking = Booking::whereDate('created_at', today())->count();

        // Transaksi terbaru (5 terakhir)
        $recentBookings = Booking::with(['user', 'showtime.movie'])
            ->latest()
            ->limit(5)
            ->get();

        // Film paling laris (berdasarkan jumlah tiket terjual)
        $topMovies = Movie::with('genres')
            ->withCount(['showtimes as sold' => fn ($q) => $q->whereHas('bookings', fn ($b) => $b->whereIn('status', ['paid', 'confirmed']))])
            ->orderByDesc('sold')
            ->limit(5)
            ->get();

        // Jadwal tayang hari ini
        $todayShowtimes = Showtime::with(['movie', 'studio'])
            ->whereDate('starts_at', today())
            ->orderBy('starts_at')
            ->get();

        $data = [
            'totalBooking' => $totalBooking,
            'pendingBooking' => $pendingBooking,
            'paidBooking' => $paidBooking,
            'revenue' => $revenue,
            'todayBooking' => $todayBooking,
            'recentBookings' => $recentBookings,
            'topMovies' => $topMovies,
            'todayShowtimes' => $todayShowtimes,
        ];

        // Tambahan data khusus admin.
        if ($user->isAdmin()) {
            $data['totalUser'] = User::count();
            $data['totalMovie'] = Movie::count();
            $data['totalTicket'] = Ticket::count();
            $data['totalPayment'] = Payment::count();
        }

        return view('dashboard.index', $data);
    }
}
