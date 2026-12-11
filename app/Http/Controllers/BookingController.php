<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Http\Requests\CancelBookingRequest;
use App\Models\Booking;
use App\Models\Seat;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

/**
 * Controller alur pemesanan tiket untuk PENONTON.
 *
 * Alur:
 *   pilih jadwal -> pilih kursi -> konfirmasi (checkout) -> bayar -> verifikasi kasir -> e-ticket
 */
class BookingController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService,
    ) {}

    /**
     * Halaman pilih kursi.
     */
    public function selectSeat(Showtime $showtime): View
    {
        // Jadwal yang sudah lewat / dibatalkan tidak boleh dipesan.
        if ($showtime->starts_at->isPast() || $showtime->status === 'cancelled') {
            return redirect()->route('showtimes.index')->with('error', 'Jadwal ini sudah tidak bisa dipesan.');
        }

        // Ambil semua kursi di studio + kursi yang sudah terpesan pada jadwal ini.
        $seats = Seat::where('studio_id', $showtime->studio_id)->orderBy('row_label')->orderBy('number')->get();
        $bookedIds = $showtime->bookingSeats()->pluck('seat_id')->all();

        return view('booking.select-seat', [
            'showtime' => $showtime->load(['movie', 'studio']),
            'seats' => $seats,
            'bookedIds' => $bookedIds,
        ]);
    }

    /**
     * Menyimpan transaksi booking baru.
     */
    public function store(BookingRequest $request): RedirectResponse
    {
        $showtime = Showtime::findOrFail($request->validated()['showtime_id']);

        try {
            $booking = $this->bookingService->createBooking(
                user: $request->user(),
                showtime: $showtime,
                seatIds: $request->validated()['seats'],
                promoCode: $request->validated()['promo_code'] ?? null,
                note: $request->validated()['note'] ?? null,
            );
        } catch (RuntimeException $e) {
            // Error yang terjadi karena validasi bisnis (mis. kursi sudah terisi).
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()
            ->route('booking.payment', $booking)
            ->with('success', 'Transaksi berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    /**
     * Halaman pembayaran (pilih metode bayar & unggah bukti transfer).
     */
    public function payment(Booking $booking): View
    {
        $this->authorize('view', $booking);

        return view('booking.payment', [
            'booking' => $booking->load(['bookingSeats.seat', 'showtime.movie', 'showtime.studio', 'promo']),
        ]);
    }

    /**
     * Menyimpan data pembayaran yang dikirim user.
     *
     * Transaksi tetap berstatus "pending" sampai diverifikasi oleh kasir.
     */
    public function processPayment(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('view', $booking);

        if (! $booking->isPending()) {
            return redirect()->route('booking.detail', $booking)
                ->with('error', 'Transaksi ini sudah diproses.');
        }

        $data = $request->validate([
            'payment_method' => ['required', 'in:qris,bank_transfer,cash'],
            'reference' => ['nullable', 'string', 'max:60'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        // Simpan bukti transfer ke Laravel Storage (disk "public").
        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('payment-proofs', 'public');
        }

        $booking->payments()->create([
            'user_id' => $request->user()->id,
            'method' => $data['payment_method'],
            'amount' => $booking->total,
            'status' => 'pending',
            'reference' => $data['reference'] ?? null,
            'proof_path' => $proofPath,
        ]);

        $booking->update(['payment_method' => $data['payment_method']]);

        return redirect()
            ->route('booking.detail', $booking)
            ->with('success', 'Bukti pembayaran tersimpan. Menunggu verifikasi kasir.');
    }

    /**
     * Halaman daftar transaksi / tiket milik user yang sedang login.
     */
    public function myBookings(Request $request): View
    {
        $bookings = Booking::with(['showtime.movie', 'showtime.studio', 'tickets'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('booking.my-tickets', ['bookings' => $bookings]);
    }

    /**
     * Detail transaksi + statusnya.
     */
    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        return view('booking.detail', [
            'booking' => $booking->load(['bookingSeats.seat', 'showtime.movie', 'showtime.studio', 'promo', 'payments', 'tickets']),
        ]);
    }

    /**
     * Membatalkan transaksi (oleh penonton sendiri atau staf).
     */
    public function cancel(CancelBookingRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        try {
            $this->bookingService->cancelBooking($booking, $request->validated()['reason'] ?? null);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Transaksi berhasil dibatalkan dan kursi dilepas.');
    }

    /**
     * Halaman e-ticket.
     */
    public function ticket(Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        return view('booking.ticket', [
            'ticket' => $ticket->load(['booking.showtime.movie', 'booking.showtime.studio', 'user']),
        ]);
    }
}
