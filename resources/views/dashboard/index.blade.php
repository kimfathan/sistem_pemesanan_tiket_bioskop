@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Dashboard</h3>
            <p class="text-muted-mf small mb-0">
                Halo, {{ auth()->user()->name }}! Berikut ringkasan aktivitas bioskop hari ini.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn-outline-mf">
                <i class="bi bi-hourglass-split"></i> Menunggu Verifikasi
            </a>
            <a href="{{ route('admin.tickets.index') }}" class="btn-red">
                <i class="bi bi-ticket-perforated"></i> Check-in Tiket
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= KARTU STATISTIK UTAMA ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <x-stat-card label="Total Transaksi" :value="$totalBooking" icon="bi-receipt" color="#e50914"
                subtitle="Sepanjang waktu" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card label="Menunggu Verifikasi" :value="$pendingBooking" icon="bi-hourglass-split" color="#ffc107"
                subtitle="Perlu diperiksa kasir" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card label="Transaksi Lunas" :value="$paidBooking" icon="bi-check-circle" color="#28a745"
                subtitle="Sudah dibayar / dipakai" />
        </div>
        <div class="col-6 col-xl-3">
            <x-stat-card label="Total Pendapatan" :value="'Rp' . number_format($revenue)" icon="bi-cash-coin" color="#4dabf7"
                subtitle="Dari transaksi lunas" />
        </div>
    </div>

    {{-- ================= KARTU STATISTIK TAMBAHAN (KHUSUS ADMIN) ================= --}}
    @if (auth()->user()->isAdmin())
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <x-stat-card label="Transaksi Hari Ini" :value="$todayBooking" icon="bi-calendar-check" color="#845ef7"
                    subtitle="Dibuat hari ini" />
            </div>
            <div class="col-6 col-xl-3">
                <x-stat-card label="Total Pengguna" :value="$totalUser" icon="bi-people" color="#20c997"
                    subtitle="Admin, kasir, penonton" />
            </div>
            <div class="col-6 col-xl-3">
                <x-stat-card label="Total Film" :value="$totalMovie" icon="bi-film" color="#ff922b"
                    subtitle="Tersimpan di katalog" />
            </div>
            <div class="col-6 col-xl-3">
                <x-stat-card label="Total Tiket" :value="$totalTicket" icon="bi-ticket-perforated" color="#e50914"
                    subtitle="Tiket terbit" />
            </div>
            <div class="col-6 col-xl-3">
                <x-stat-card label="Total Pembayaran" :value="$totalPayment" icon="bi-credit-card" color="#20c997"
                    subtitle="Riwayat pembayaran masuk" />
            </div>
        </div>
    @endif

    <div class="row g-4">

        {{-- ================= TRANSAKSI TERBARU ================= --}}
        <div class="col-12 col-xl-8">
            <div class="mf-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Transaksi Terbaru</h5>
                    <a href="{{ route('admin.orders.index') }}" class="small">Lihat semua</a>
                </div>

                @if ($recentBookings->isEmpty())
                    <x-empty-state icon="bi-receipt" title="Belum ada transaksi"
                        message="Transaksi yang dibuat pemesan akan tampil di sini." />
                @else
                    <div class="table-responsive">
                        <table class="table table-mf align-middle">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Pemesan</th>
                                    <th>Film</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentBookings as $booking)
                                    <tr>
                                        <td class="fw-semibold">{{ $booking->booking_code }}</td>
                                        <td class="text-muted-mf small">{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $booking->user?->name ?? '-' }}</td>
                                        <td>{{ $booking->showtime?->movie?->title ?? '-' }}</td>
                                        <td class="price-tag">Rp {{ number_format($booking->total) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $booking->statusColor() }}">
                                                {{ $booking->statusLabel() }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- ================= FILM PALING LARIS ================= --}}
        <div class="col-12 col-xl-4">
            <div class="mf-card mb-4">
                <h5 class="mb-3">Film Paling Laris</h5>

                @if ($topMovies->isEmpty())
                    <x-empty-state icon="bi-film" title="Belum ada data"
                        message="Belum ada tiket terjual untuk film mana pun." />
                @else
                    <ol class="list-unstyled mb-0">
                        @foreach ($topMovies as $movie)
                            <li class="d-flex justify-content-between align-items-center py-2"
                                style="border-bottom: 1px solid var(--mf-border);">
                                <div>
                                    <div class="fw-semibold">{{ $movie->title }}</div>
                                    <div class="small text-muted-mf">
                                        {{ $movie->genres->pluck('name')->implode(', ') ?: 'Tanpa genre' }}
                                    </div>
                                </div>
                                <span class="badge bg-dark border">{{ $movie->sold }} tiket</span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>
    </div>

    {{-- ================= JADWAL TAYANG HARI INI ================= --}}
    <div class="mf-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Jadwal Tayang Hari Ini</h5>
            <a href="{{ route('admin.showtimes.index') }}" class="small">Kelola jadwal</a>
        </div>

        @if ($todayShowtimes->isEmpty())
            <x-empty-state icon="bi-calendar-week" title="Belum ada jadwal hari ini"
                message="Tambahkan jadwal tayang agar tampil di sini." />
        @else
            <div class="table-responsive">
                <table class="table table-mf align-middle">
                    <thead>
                        <tr>
                            <th>Jam Mulai</th>
                            <th>Film</th>
                            <th>Studio</th>
                            <th>Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($todayShowtimes as $showtime)
                            <tr>
                                <td class="fw-semibold">{{ $showtime->starts_at->format('H:i') }}</td>
                                <td>{{ $showtime->movie?->title ?? '-' }}</td>
                                <td>{{ $showtime->studio?->name ?? '-' }}</td>
                                <td class="price-tag">Rp {{ number_format($showtime->price) }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ ucfirst($showtime->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
