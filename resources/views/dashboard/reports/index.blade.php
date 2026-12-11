@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')

    @php
        // Pagination memakai markup Bootstrap 5 (bukan Tailwind bawaan Laravel).
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        // Filter yang sedang aktif, dibersihkan dari nilai kosong supaya filter
        // ikut terbawa saat membuka tautan unduh PDF / Excel.
        $filterAktif = array_filter($filters, fn ($value) => $value !== null && $value !== '');
        $queryFilter = http_build_query($filterAktif);
    @endphp

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Laporan Transaksi</h3>
            <p class="text-muted-mf small mb-0">
                Rekapitulasi transaksi berdasarkan rentang tanggal, status, dan nama film.
                @if ($filterAktif)
                    <br><span class="small">Filter aktif: {{ $queryFilter }}</span>
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.reports.pdf') }}{{ $queryFilter ? '?' . $queryFilter : '' }}" class="btn-outline-mf">
                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
            </a>
            <a href="{{ route('admin.reports.excel') }}{{ $queryFilter ? '?' . $queryFilter : '' }}" class="btn-red">
                <i class="bi bi-file-earmark-excel"></i> Unduh Excel
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= FILTER ================= --}}
    <div class="mf-card mb-4">
        <form action="{{ route('admin.reports.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label for="from">Dari Tanggal</label>
                    <input type="date" name="from" id="from" class="form-control" value="{{ $filters['from'] ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label for="to">Sampai Tanggal</label>
                    <input type="date" name="to" id="to" class="form-control" value="{{ $filters['to'] ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Menunggu Verifikasi</option>
                        <option value="paid" @selected(($filters['status'] ?? '') === 'paid')>Sudah Dibayar</option>
                        <option value="confirmed" @selected(($filters['status'] ?? '') === 'confirmed')>Tiket Digunakan</option>
                        <option value="cancelled" @selected(($filters['status'] ?? '') === 'cancelled')>Dibatalkan</option>
                        <option value="expired" @selected(($filters['status'] ?? '') === 'expired')>Kedaluwarsa</option>
                        <option value="refunded" @selected(($filters['status'] ?? '') === 'refunded')>Dikembalikan</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="movie">Cari Film</label>
                    <input type="text" name="movie" id="movie" class="form-control"
                        value="{{ $filters['movie'] ?? '' }}" placeholder="Contoh: Dune">
                </div>

            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn-red">
                    <i class="bi bi-funnel"></i> Terapkan
                </button>
                <a href="{{ route('admin.reports.index') }}" class="btn-outline-mf">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>

    {{-- ================= RINGKASAN ANGKA ================= --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-4">
            <x-stat-card label="Total Transaksi" :value="$summary['total_transaksi']" icon="bi-receipt" color="#e50914"
                subtitle="Sesuai filter aktif" />
        </div>
        <div class="col-6 col-xl-4">
            <x-stat-card label="Total Tiket" :value="$summary['total_tiket']" icon="bi-ticket-perforated" color="#845ef7"
                subtitle="Dari transaksi lunas" />
        </div>
        <div class="col-6 col-xl-4">
            <x-stat-card label="Total Pendapatan" :value="'Rp' . number_format($summary['total_pendapatan'])"
                icon="bi-cash-coin" color="#28a745" subtitle="Transaksi lunas saja" />
        </div>
        <div class="col-6 col-xl-4">
            <x-stat-card label="Total Diskon" :value="'Rp' . number_format($summary['total_diskon'])" icon="bi-percent"
                color="#ff922b" subtitle="Potongan promo diberikan" />
        </div>
        <div class="col-6 col-xl-4">
            <x-stat-card label="Menunggu Verifikasi" :value="$summary['menunggu_verifikasi']" icon="bi-hourglass-split"
                color="#ffc107" subtitle="Perlu diperiksa kasir" />
        </div>
        <div class="col-6 col-xl-4">
            <x-stat-card label="Dibatalkan / Kedaluwarsa" :value="$summary['dibatalkan']" icon="bi-x-circle"
                color="#868e96" subtitle="Tidak menghasilkan pendapatan" />
        </div>
    </div>

    {{-- ================= REKAP PER STATUS ================= --}}
    <div class="mf-card mb-4">
        <h5 class="mb-3">Rekapitulasi per Status</h5>

        @if (empty($statusRecap))
            <x-empty-state icon="bi-bar-chart-line" title="Belum ada data"
                message="Tidak ada transaksi yang cocok dengan filter." />
        @else
            <div class="table-responsive">
                <table class="table table-mf align-middle">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Jumlah Transaksi</th>
                            <th>Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($statusRecap as $row)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $row['label'] }}</span>
                                </td>
                                <td>{{ $row['jumlah'] }}</td>
                                <td class="price-tag">Rp {{ number_format($row['total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ================= REKAP PER FILM ================= --}}
    <div class="mf-card mb-4">
        <h5 class="mb-3">Rekapitulasi per Film</h5>

        @if (empty($movieRecap))
            <x-empty-state icon="bi-film" title="Belum ada data"
                message="Tidak ada transaksi yang cocok dengan filter." />
        @else
            <div class="table-responsive">
                <table class="table table-mf align-middle">
                    <thead>
                        <tr>
                            <th>Film</th>
                            <th>Transaksi</th>
                            <th>Tiket</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movieRecap as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row['movie'] }}</td>
                                <td>{{ $row['transaksi'] }}</td>
                                <td>{{ $row['tiket'] }}</td>
                                <td class="price-tag">Rp {{ number_format($row['total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- ================= TABEL TRANSAKSI ================= --}}
    <div class="mf-card">
        <h5 class="mb-3">Detail Transaksi</h5>

        @if ($bookings->isEmpty())
            <x-empty-state icon="bi-receipt" title="Belum ada transaksi"
                message="Coba ubah filter atau rentang tanggal." />
        @else
            <div class="table-responsive">
                <table class="table table-mf align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Pemesan</th>
                            <th>Film</th>
                            <th>Kursi</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="fw-semibold">{{ $booking->booking_code }}</td>
                                <td class="text-muted-mf small">{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $booking->user?->name ?? '-' }}</td>
                                <td>{{ $booking->showtime?->movie?->title ?? '-' }}</td>
                                <td>{{ $booking->total_seats }}</td>
                                <td class="price-tag">Rp {{ number_format($booking->total) }}</td>
                                <td>
                                    <span class="badge bg-{{ $booking->statusColor() }}">{{ $booking->statusLabel() }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ================= PAGINASI ================= --}}
            <div class="mt-3">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

@endsection
