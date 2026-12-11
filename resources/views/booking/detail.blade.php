@extends('layouts.app')

@section('title', 'Detail Transaksi - ' . config('app.name'))

@section('content')

<div class="container py-5">

    {{-- Judul halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="section-title mb-1">Detail <span>Transaksi</span></h1>
            <p class="text-muted-mf mb-0 small">
                Kode booking <strong>{{ $booking->booking_code }}</strong>
                &mdash; dibuat {{ $booking->created_at->format('d M Y H:i') }} WIB
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('booking.my') }}" class="btn-outline-mf">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <span class="badge bg-{{ $booking->statusColor() }} fs-6">
                {{ $booking->statusLabel() }}
            </span>
        </div>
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

    <div class="row g-4">

        {{-- ============ KOLOM KIRI: RINGKASAN TRANSAKSI ============ --}}
        <div class="col-lg-5">

            <div class="mf-card h-100">

                <h2 class="section-title" style="font-size:20px;">Ringkasan <span>Transaksi</span></h2>

                {{-- Data film, jadwal, dan studio --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="fw-semibold">{{ $booking->showtime->movie->title }}</div>
                        <div class="small text-muted-mf">
                            <i class="bi bi-calendar-event"></i>
                            {{ $booking->showtime->starts_at->format('d M Y H:i') }} WIB
                        </div>
                        <div class="small text-muted-mf">
                            <i class="bi bi-building"></i>
                            {{ $booking->showtime->studio->name }}
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="section-label">Kode Booking</div>
                        <div class="fw-semibold">{{ $booking->booking_code }}</div>
                    </div>
                </div>

                {{-- Daftar kursi yang dipesan beserta harganya --}}
                <div class="section-label mb-2">Kursi</div>
                <div class="mb-3">
                    @foreach ($booking->bookingSeats as $bookingSeat)
                        <div class="d-flex justify-content-between align-items-center py-2"
                            style="border-bottom:1px solid var(--mf-border);">
                            <span class="small">
                                <i class="bi bi-chair"></i>
                                {{ $bookingSeat->seat->seat_code }}
                                <span class="text-muted-mf">({{ ucfirst($bookingSeat->seat->type ?? 'Regular') }})</span>
                            </span>
                            <span class="small">{{ 'Rp' . number_format($bookingSeat->price) }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Promo yang dipakai --}}
                @if ($booking->promo)
                    <div class="d-flex justify-content-between align-items-center py-2 mb-2"
                        style="border-bottom:1px solid var(--mf-border);">
                        <span class="small">
                            <i class="bi bi-tag"></i>
                            Promo <code class="badge-genre">{{ $booking->promo->code }}</code>
                            <span class="text-muted-mf d-block">{{ $booking->promo->name }}</span>
                        </span>
                        <span class="small text-success">
                            -{{ 'Rp' . number_format($booking->discount) }}
                        </span>
                    </div>
                @endif

                {{-- Rincian biaya --}}
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--mf-border);">
                    <span class="small text-muted-mf">Subtotal</span>
                    <span class="small">{{ 'Rp' . number_format($booking->subtotal) }}</span>
                </div>

                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--mf-border);">
                    <span class="small text-muted-mf">Diskon</span>
                    <span class="small text-success">-{{ 'Rp' . number_format($booking->discount) }}</span>
                </div>

                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--mf-border);">
                    <span class="small text-muted-mf">Biaya layanan</span>
                    <span class="small">{{ 'Rp' . number_format($booking->service_fee) }}</span>
                </div>

                {{-- Total akhir --}}
                <div class="d-flex justify-content-between align-items-center py-3">
                    <span class="fw-semibold">Total</span>
                    <span class="price-tag" style="font-size:20px;">
                        {{ 'Rp' . number_format($booking->total) }}
                    </span>
                </div>

                {{-- Catatan transaksi --}}
                @if ($booking->note)
                    <div class="p-3 mt-2" style="background:var(--mf-surface-2); border-radius:12px;">
                        <div class="section-label mb-1">Catatan</div>
                        <div class="small">{{ $booking->note }}</div>
                    </div>
                @endif

            </div>
        </div>

        {{-- ============ KOLOM KANAN: PEMBAYARAN, TIKET, AKSI ============ --}}
        <div class="col-lg-7">

            {{-- Riwayat pembayaran --}}
            <div class="mf-card mb-4">
                <h2 class="section-title" style="font-size:20px;">Riwayat <span>Pembayaran</span></h2>

                @if ($booking->payments->isEmpty())
                    <p class="small text-muted-mf mb-0">
                        Belum ada pembayaran tercatat untuk transaksi ini.
                    </p>
                @else
                    <div class="table-responsive">
                        <table class="table table-mf align-middle">
                            <thead>
                                <tr>
                                    <th>Metode</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Waktu Bayar</th>
                                    <th>Bukti</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->methodLabel() }}</td>
                                        <td>{{ 'Rp' . number_format($payment->amount) }}</td>
                                        <td>
                                            @php
                                                $paymentStatus = [
                                                    'pending' => ['warning', 'Menunggu'],
                                                    'success' => ['success', 'Berhasil'],
                                                    'failed' => ['danger', 'Gagal'],
                                                    'refunded' => ['dark', 'Dikembalikan'],
                                                ][$payment->status] ?? ['secondary', ucfirst($payment->status)];
                                            @endphp
                                            <span class="badge bg-{{ $paymentStatus[0] }}">
                                                {{ $paymentStatus[1] }}
                                            </span>
                                        </td>
                                        <td class="small text-muted-mf">
                                            {{ $payment->paid_at?->format('d M Y H:i') ?? '-' }}
                                        </td>
                                        <td>
                                            @if ($payment->proofUrl())
                                                <a href="{{ $payment->proofUrl() }}" target="_blank" rel="noopener"
                                                    class="small">
                                                    <i class="bi bi-paperclip"></i> Lihat
                                                </a>
                                            @else
                                                <span class="small text-muted-mf">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Tiket yang sudah terbit --}}
            <div class="mf-card mb-4">
                <h2 class="section-title" style="font-size:20px;">Tiket <span>Diterbitkan</span></h2>

                @if ($booking->tickets->isEmpty())
                    <p class="small text-muted-mf mb-0">
                        Tiket akan terbit otomatis setelah pembayaran diverifikasi kasir.
                    </p>
                @else
                    <div class="table-responsive">
                        <table class="table table-mf align-middle">
                            <thead>
                                <tr>
                                    <th>Kode Tiket</th>
                                    <th>Kursi</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->tickets as $ticket)
                                    <tr>
                                        <td class="fw-semibold">{{ $ticket->ticket_code }}</td>
                                        <td>{{ $ticket->seat_code }}</td>
                                        <td>{{ 'Rp' . number_format($ticket->price) }}</td>
                                        <td>
                                            @php
                                                $ticketStatus = [
                                                    'issued' => ['success', 'Diterbitkan'],
                                                    'used' => ['secondary', 'Sudah Digunakan'],
                                                    'void' => ['danger', 'Dibatalkan'],
                                                ][$ticket->status] ?? ['secondary', ucfirst($ticket->status)];
                                            @endphp
                                            <span class="badge bg-{{ $ticketStatus[0] }}">
                                                {{ $ticketStatus[1] }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('tickets.show', $ticket->id) }}" class="btn-outline-mf">
                                                <i class="bi bi-ticket-perforated"></i> E-Ticket
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Aksi transaksi --}}
            <div class="mf-card">
                <h2 class="section-title" style="font-size:20px;">Aksi</h2>

                <div class="d-flex flex-column flex-sm-row gap-2">

                    {{-- Bayar ketika masih menunggu verifikasi --}}
                    @if ($booking->isPending())
                        <a href="{{ route('booking.payment', $booking) }}" class="btn-red">
                            <i class="bi bi-wallet2"></i> Bayar Sekarang
                        </a>
                    @endif

                    {{-- Pembatalan transaksi --}}
                    @if ($booking->isCancellable())
                        <form action="{{ route('booking.cancel', $booking) }}" method="POST" class="d-flex flex-column flex-sm-row gap-2">
                            @csrf
                            <input type="text" class="form-control" name="reason" maxlength="255"
                                placeholder="Alasan pembatalan (opsional)"
                                value="{{ old('reason') }}">
                            <button type="submit" class="btn-outline-mf text-danger">
                                <i class="bi bi-x-circle"></i> Batalkan
                            </button>
                        </form>
                    @endif

                </div>

                @if (! $booking->isPending() && ! $booking->isCancellable())
                    <p class="small text-muted-mf mb-0">
                        Transaksi ini sudah selesai diproses dan tidak dapat diubah lagi.
                    </p>
                @endif
            </div>

        </div>

    </div>

</div>

@endsection
