<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelBookingRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

/**
 * Controller Transaksi / Pesanan (untuk KASIR & ADMIN).
 *
 * Di halaman ini kasir melakukan verifikasi pembayaran:
 *   PENDING -> (verifikasi) -> PAID -> (tiket terbit)
 */
class OrderController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService,
    ) {}

    /**
     * Daftar transaksi dengan filter status, pencarian, dan rentang tanggal.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Booking::class);

        $bookings = Booking::with(['user', 'showtime.movie', 'showtime.studio', 'payments'])
            ->filter($request->only(['from', 'to', 'status', 'movie']))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        // Rekap jumlah per status (untuk tab filter di atas tabel).
        $counts = Booking::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('dashboard.orders.index', [
            'bookings' => $bookings,
            'counts' => $counts,
            'filters' => $request->only(['from', 'to', 'status', 'movie']),
        ]);
    }

    /**
     * Detail transaksi, termasuk bukti pembayaran yang diunggah user.
     */
    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        return view('dashboard.orders.show', [
            'booking' => $booking->load(['user', 'bookingSeats.seat', 'showtime.movie', 'showtime.studio', 'promo', 'payments', 'tickets']),
        ]);
    }

    /**
     * Kasir memverifikasi pembayaran -> transaksi jadi "paid" dan tiket terbit.
     */
    public function verify(Booking $booking): RedirectResponse
    {
        $this->authorize('verify', $booking);

        try {
            $this->bookingService->verifyPayment($booking);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pembayaran terverifikasi. Tiket berhasil diterbitkan.');
    }

    /**
     * Membatalkan transaksi (oleh kasir/admin).
     */
    public function cancel(CancelBookingRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        try {
            $this->bookingService->cancelBooking($booking, $request->validated()['reason'] ?? null);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Transaksi berhasil dibatalkan.');
    }

    /**
     * Menghapus transaksi (hanya admin, memakai SoftDeletes).
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $this->authorize('delete', $booking);

        $booking->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Transaksi dihapus (soft delete).');
    }
}
