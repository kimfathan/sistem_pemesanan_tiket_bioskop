@extends('layouts.admin')

@section('title', 'Transaksi')

@section('content')

    @php
        // Pagination memakai markup Bootstrap 5 (bukan Tailwind bawaan Laravel).
        \Illuminate\Pagination\Paginator::useBootstrapFive();
    @endphp

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Transaksi</h3>
            <p class="text-muted-mf small mb-0">
                Daftar seluruh pemesanan tiket beserta status pembayarannya.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.tickets.index') }}" class="btn-outline-mf">
                <i class="bi bi-ticket-perforated"></i> Tiket &amp; Check-in
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= FILTER ================= --}}
    <div class="mf-card mb-4">
        <form action="{{ route('admin.orders.index') }}" method="GET">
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
                <a href="{{ route('admin.orders.index') }}" class="btn-outline-mf">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>

    {{-- ================= TAB FILTER PER STATUS ================= --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.orders.index') }}"
            class="btn btn-sm {{ empty($filters['status']) ? 'btn-red' : 'btn-outline-mf' }}">
            Semua <span class="badge bg-dark ms-1">{{ $counts->sum() }}</span>
        </a>
        @foreach (['pending' => 'Menunggu Verifikasi', 'paid' => 'Sudah Dibayar', 'confirmed' => 'Tiket Digunakan', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa', 'refunded' => 'Dikembalikan'] as $key => $label)
            <a href="{{ route('admin.orders.index', array_merge(array_filter($filters, fn ($v) => $v !== null && $v !== ''), ['status' => $key])) }}"
                class="btn btn-sm {{ ($filters['status'] ?? '') === $key ? 'btn-red' : 'btn-outline-mf' }}">
                {{ $label }} <span class="badge bg-dark ms-1">{{ $counts->get($key, 0) }}</span>
            </a>
        @endforeach
    </div>

    {{-- ================= TABEL TRANSAKSI ================= --}}
    <div class="mf-card">
        @if ($bookings->isEmpty())
            <x-empty-state icon="bi-receipt" title="Belum ada transaksi"
                message="Coba ubah filter atau tunggu ada pemesanan baru." />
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="fw-semibold">{{ $booking->booking_code }}</td>
                                <td class="text-muted-mf small">{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $booking->user?->name ?? '-' }}</td>
                                <td>{{ $booking->showtime?->movie?->title ?? '-' }}</td>
                                <td>{{ $booking->total_seats }} kursi</td>
                                <td class="price-tag">Rp {{ number_format($booking->total) }}</td>
                                <td>
                                    <span class="badge bg-{{ $booking->statusColor() }}">{{ $booking->statusLabel() }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('admin.orders.show', $booking) }}" class="btn btn-sm btn-outline-mf">
                                            Detail
                                        </a>

                                        {{-- Tombol verifikasi hanya untuk transaksi yang masih menunggu --}}
                                        @if ($booking->isPending())
                                            <form method="POST" action="{{ route('admin.orders.verify', $booking) }}"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-red">Verifikasi</button>
                                            </form>
                                        @endif
                                    </div>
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
