@extends('layouts.admin')

@section('title', 'Detail Transaksi')

@section('content')

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Detail Transaksi</h3>
            <p class="text-muted-mf small mb-0">
                Kode booking <span class="fw-semibold">{{ $booking->booking_code }}</span> &middot;
                dibuat {{ $booking->created_at->format('d/m/Y H:i') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.orders.index') }}" class="btn-outline-mf">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    <div class="row g-4">

        {{-- ================= INFORMASI TRANSAKSI ================= --}}
        <div class="col-12 col-lg-5">
            <div class="mf-card mb-4">
                <h5 class="mb-3">Informasi Transaksi</h5>

                <table class="table table-mf table-borderless">
                    <tbody>
                        <tr>
                            <td class="text-muted-mf small">Kode Booking</td>
                            <td class="text-end fw-semibold">{{ $booking->booking_code }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted-mf small">Pemesan</td>
                            <td class="text-end">{{ $booking->user?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted-mf small">Email</td>
                            <td class="text-end">{{ $booking->user?->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted-mf small">Film</td>
                            <td class="text-end">{{ $booking->showtime?->movie?->title ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted-mf small">Jadwal Tayang</td>
                            <td class="text-end">
                                {{ $booking->showtime?->starts_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted-mf small">Studio</td>
                            <td class="text-end">{{ $booking->showtime?->studio?->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted-mf small">Metode Bayar</td>
                            <td class="text-end">{{ ucfirst($booking->payment_method ?? '-') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted-mf small">Status</td>
                            <td class="text-end">
                                <span class="badge bg-{{ $booking->statusColor() }}">{{ $booking->statusLabel() }}</span>
                            </td>
                        </tr>
                        @if ($booking->paid_at)
                            <tr>
                                <td class="text-muted-mf small">Dibayar Pada</td>
                                <td class="text-end">{{ $booking->paid_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endif
                        @if ($booking->cancelled_at)
                            <tr>
                                <td class="text-muted-mf small">Dibatalkan Pada</td>
                                <td class="text-end">{{ $booking->cancelled_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endif
                        @if ($booking->note)
                            <tr>
                                <td class="text-muted-mf small">Catatan</td>
                                <td class="text-end">{{ $booking->note }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            {{-- ================= RINCIAN HARGA ================= --}}
            <div class="mf-card mb-4">
                <h5 class="mb-3">Rincian Harga</h5>

                <table class="table table-mf table-borderless">
                    <tbody>
                        <tr>
                            <td class="text-muted-mf">Subtotal ({{ $booking->total_seats }} kursi)</td>
                            <td class="text-end">Rp {{ number_format($booking->subtotal) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted-mf">Diskon</td>
                            <td class="text-end text-danger">- Rp {{ number_format($booking->discount) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted-mf">Biaya Layanan</td>
                            <td class="text-end">Rp {{ number_format($booking->service_fee) }}</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Total Bayar</td>
                            <td class="text-end price-tag">Rp {{ number_format($booking->total) }}</td>
                        </tr>
                    </tbody>
                </table>

                {{-- ================= INFO PROMO ================= --}}
                @if ($booking->promo)
                    <div class="mt-3 p-3" style="background: var(--mf-surface-2); border-radius: 12px;">
                        <div class="section-label mb-1">Promo Digunakan</div>
                        <div class="fw-semibold">{{ $booking->promo->name }}
                            <span class="badge bg-danger ms-1">{{ $booking->promo->code }}</span>
                        </div>
                        <div class="small text-muted-mf">
                            Diskon {{ $booking->promo->discount_percent }}%
                            @if ($booking->promo->max_discount > 0)
                                (maks. Rp {{ number_format($booking->promo->max_discount) }})
                            @endif
                            &middot; minimum belanja Rp {{ number_format($booking->promo->min_total) }}
                        </div>
                    </div>
                @else
                    <div class="mt-3 small text-muted-mf">Transaksi ini tidak memakai promo.</div>
                @endif
            </div>

            {{-- ================= AKSI TRANSAKSI ================= --}}
            <div class="mf-card">
                <h5 class="mb-3">Aksi</h5>

                @if ($booking->isPending())
                    <form method="POST" action="{{ route('admin.orders.verify', $booking) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="btn-red w-100">
                            <i class="bi bi-check-circle"></i> Verifikasi Pembayaran
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.orders.cancel', $booking) }}">
                        @csrf
                        <label for="reason">Alasan Pembatalan (opsional)</label>
                        <input type="text" name="reason" id="reason" class="form-control mb-2"
                            placeholder="Contoh: Bukti pembayaran tidak sesuai">
                        <button type="submit" class="btn-outline-mf w-100"
                            onclick="return confirm({{ Js::from('Batalkan transaksi ' . $booking->booking_code . '?') }})">
                            <i class="bi bi-x-circle"></i> Batalkan
                        </button>
                    </form>
                @else
                    <p class="small text-muted-mf mb-0">
                        Transaksi berstatus <strong>{{ $booking->statusLabel() }}</strong>
                        sehingga tidak bisa diverifikasi atau dibatalkan lagi.
                    </p>
                @endif
            </div>
        </div>

        {{-- ================= KURSI, PEMBAYARAN & TIKET ================= --}}
        <div class="col-12 col-lg-7">

            {{-- ================= DAFTAR KURSI ================= --}}
            <div class="mf-card mb-4">
                <h5 class="mb-3">Kursi Dipesan ({{ $booking->total_seats }} kursi)</h5>

                @if ($booking->bookingSeats->isEmpty())
                    <x-empty-state icon="bi-grid-3x3" title="Tidak ada kursi"
                        message="Detail kursi tidak ditemukan." />
                @else
                    <div class="table-responsive">
                        <table class="table table-mf align-middle">
                            <thead>
                                <tr>
                                    <th>Kode Kursi</th>
                                    <th>Baris</th>
                                    <th>Nomor</th>
                                    <th>Tipe</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->bookingSeats as $bookingSeat)
                                    <tr>
                                        <td class="fw-semibold">{{ $bookingSeat->seat?->seat_code ?? '-' }}</td>
                                        <td>{{ $bookingSeat->seat?->row_label ?? '-' }}</td>
                                        <td>{{ $bookingSeat->seat?->number ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ ucfirst($bookingSeat->seat?->type ?? '-') }}</span>
                                        </td>
                                        <td class="price-tag">Rp {{ number_format($bookingSeat->price) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- ================= RIWAYAT PEMBAYARAN ================= --}}
            <div class="mf-card mb-4">
                <h5 class="mb-3">Riwayat Pembayaran</h5>

                @if ($booking->payments->isEmpty())
                    <x-empty-state icon="bi-credit-card" title="Belum ada pembayaran"
                        message="Pemesan belum melakukan pembayaran." />
                @else
                    <div class="table-responsive">
                        <table class="table table-mf align-middle">
                            <thead>
                                <tr>
                                    <th>Metode</th>
                                    <th>Referensi</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Waktu</th>
                                    <th>Bukti</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->methodLabel() }}</td>
                                        <td class="small">{{ $payment->reference ?? '-' }}</td>
                                        <td class="price-tag">Rp {{ number_format($payment->amount) }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ ucfirst($payment->status) }}</span>
                                        </td>
                                        <td class="small text-muted-mf">
                                            {{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}
                                        </td>
                                        <td>
                                            @if ($payment->proofUrl())
                                                <a href="{{ $payment->proofUrl() }}" target="_blank" rel="noopener"
                                                    class="small">
                                                    <i class="bi bi-file-earmark-image"></i> Lihat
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

            {{-- ================= TIKET YANG TERBIT ================= --}}
            <div class="mf-card">
                <h5 class="mb-3">Tiket Terbit ({{ $booking->tickets->count() }})</h5>

                @if ($booking->tickets->isEmpty())
                    <x-empty-state icon="bi-ticket-perforated" title="Tiket belum terbit"
                        message="Tiket terbit otomatis setelah pembayaran diverifikasi." />
                @else
                    <div class="table-responsive">
                        <table class="table table-mf align-middle">
                            <thead>
                                <tr>
                                    <th>Kode Tiket</th>
                                    <th>Kursi</th>
                                    <th>Film</th>
                                    <th>Status</th>
                                    <th>Diterbitkan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->tickets as $ticket)
                                    <tr>
                                        <td class="fw-semibold">{{ $ticket->ticket_code }}</td>
                                        <td>{{ $ticket->seat_code }}</td>
                                        <td>{{ $ticket->movie_title }}</td>
                                        <td>
                                            @if ($ticket->status === 'used')
                                                <span class="badge bg-success">Sudah Dipakai</span>
                                            @elseif ($ticket->status === 'void')
                                                <span class="badge bg-secondary">Tidak Berlaku</span>
                                            @else
                                                <span class="badge bg-warning">Belum Dipakai</span>
                                            @endif
                                        </td>
                                        <td class="small text-muted-mf">
                                            {{ $ticket->issued_at?->format('d/m/Y H:i') ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
