@extends('layouts.app')

@section('title', 'Tiket Saya - ' . config('app.name'))

@section('content')

<div class="container py-5">

    {{-- Judul halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="section-title mb-1">Tiket <span>Saya</span></h1>
            <p class="text-muted-mf mb-0 small">
                Daftar seluruh transaksi dan tiket yang pernah Anda buat.
            </p>
        </div>
        <a href="{{ route('showtimes.index') }}" class="btn-red">
            <i class="bi bi-ticket-perforated"></i> Pesan Tiket
        </a>
    </div>

    {{-- Pesan flash (sukses / error) --}}
    <x-alert />

    {{-- Daftar error validasi --}}
    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-triangle"></i> Periksa kembali isian Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ============ FILTER STATUS ============ --}}
    <div class="mf-card mb-4">
        <form action="{{ route('booking.my') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-sm-6 col-lg-4">
                <label for="status">Filter Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request()->input('status') == 'pending' ? 'selected' : '' }}>
                        Menunggu Verifikasi
                    </option>
                    <option value="paid" {{ request()->input('status') == 'paid' ? 'selected' : '' }}>
                        Sudah Dibayar
                    </option>
                    <option value="confirmed" {{ request()->input('status') == 'confirmed' ? 'selected' : '' }}>
                        Tiket Digunakan
                    </option>
                    <option value="cancelled" {{ request()->input('status') == 'cancelled' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                    <option value="expired" {{ request()->input('status') == 'expired' ? 'selected' : '' }}>
                        Kedaluwarsa
                    </option>
                    <option value="refunded" {{ request()->input('status') == 'refunded' ? 'selected' : '' }}>
                        Dikembalikan
                    </option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-4">
                <button type="submit" class="btn-outline-mf">
                    <i class="bi bi-funnel"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    {{-- ============ DAFTAR TRANSAKSI ============ --}}
    @forelse ($bookings as $booking)
        <div class="mf-card mb-4">

            <div class="row g-3 align-items-start">

                {{-- Informasi utama transaksi --}}
                <div class="col-lg-8">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                        <div>
                            <div class="section-label mb-1">Kode Booking</div>
                            <div class="fw-semibold">{{ $booking->booking_code }}</div>
                        </div>
                        <span class="badge bg-{{ $booking->statusColor() }}">
                            {{ $booking->statusLabel() }}
                        </span>
                    </div>

                    <h5 class="fw-semibold mb-1" style="color:#fff;">{{ $booking->showtime->movie->title }}</h5>

                    <div class="small text-muted-mf mb-3">
                        <span class="me-3">
                            <i class="bi bi-calendar-event"></i>
                            {{ $booking->showtime->starts_at->format('d M Y H:i') }} WIB
                        </span>
                        <span class="me-3">
                            <i class="bi bi-building"></i>
                            {{ $booking->showtime->studio->name }}
                        </span>
                        <span>
                            <i class="bi bi-chair"></i>
                            {{ $booking->total_seats }} kursi
                        </span>
                    </div>

                    {{-- Nomor kursi yang dipesan --}}
                    <div class="small text-muted-mf mb-2">
                        Kursi:
                        @foreach ($booking->bookingSeats as $bs)
                            <span class="badge-genre">{{ $bs->seat->seat_code }}</span>
                        @endforeach
                    </div>

                    <div class="price-tag mt-2">
                        {{ 'Rp' . number_format($booking->total) }}
                    </div>
                </div>

                {{-- Aksi tombol --}}
                <div class="col-lg-4">
                    <div class="d-grid gap-2">

                        <a href="{{ route('booking.detail', $booking) }}" class="btn-outline-mf">
                            <i class="bi bi-eye"></i> Lihat Detail
                        </a>

                        @if ($booking->isPending())
                            <a href="{{ route('booking.payment', $booking) }}" class="btn-red">
                                <i class="bi bi-wallet2"></i> Bayar
                            </a>
                        @endif

                        {{-- Link e-ticket untuk tiket yang sudah terbit --}}
                        @foreach ($booking->tickets as $ticket)
                            @if ($ticket->status === 'issued')
                                <a href="{{ route('tickets.show', $ticket->id) }}" class="btn-outline-mf">
                                    <i class="bi bi-ticket-perforated"></i>
                                    E-Ticket {{ $ticket->ticket_code }}
                                </a>
                            @endif
                        @endforeach

                    </div>
                </div>

            </div>

        </div>
    @empty
        {{-- Belum ada transaksi --}}
        <x-empty-state icon="bi-ticket-perforated"
            title="Belum ada tiket"
            message="Anda belum memiliki transaksi. Silakan pilih jadwal film untuk memesan tiket." />
    @endforelse

</div>

@endsection
