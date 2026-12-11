@extends('layouts.admin')

@section('title', 'Tiket & Check-in')

@section('content')

    @php
        // Pagination memakai markup Bootstrap 5 (bukan Tailwind bawaan Laravel).
        \Illuminate\Pagination\Paginator::useBootstrapFive();
    @endphp

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Tiket &amp; Check-in</h3>
            <p class="text-muted-mf small mb-0">
                Cari tiket berdasarkan kode tiket, kode kursi, atau kode booking lalu lakukan check-in.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.orders.index') }}" class="btn-outline-mf">
                <i class="bi bi-receipt"></i> Transaksi
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= PENCARIAN ================= --}}
    <div class="mf-card mb-4">
        <form action="{{ route('admin.tickets.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-9">
                    <label for="search">Cari Tiket</label>
                    <input type="text" name="search" id="search" class="form-control" value="{{ $search }}"
                        placeholder="Contoh: TKT-9K2M4P atau BKG-8F3K2A">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn-red flex-fill">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('admin.tickets.index') }}" class="btn-outline-mf">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- ================= TABEL TIKET ================= --}}
    <div class="mf-card">
        @if ($tickets->isEmpty())
            <x-empty-state icon="bi-ticket-perforated" title="Tiket tidak ditemukan"
                message="Coba kata kunci lain atau kosongkan pencarian." />
        @else
            <div class="table-responsive">
                <table class="table table-mf align-middle">
                    <thead>
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Pemesan</th>
                            <th>Film</th>
                            <th>Jadwal</th>
                            <th>Kursi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td class="fw-semibold">{{ $ticket->ticket_code }}</td>
                                <td>{{ $ticket->user?->name ?? '-' }}</td>
                                <td>{{ $ticket->movie_title }}</td>
                                <td class="small text-muted-mf">
                                    {{ $ticket->showtime_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td>{{ $ticket->seat_code }}</td>
                                <td>
                                    @if ($ticket->status === 'used')
                                        <span class="badge bg-success">Sudah Dipakai</span>
                                    @elseif ($ticket->status === 'void')
                                        <span class="badge bg-secondary">Tidak Berlaku</span>
                                    @else
                                        <span class="badge bg-warning">Belum Dipakai</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($ticket->status === 'issued')
                                        <form method="POST" action="{{ route('admin.tickets.use', $ticket) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-red">Check-in</button>
                                        </form>
                                    @else
                                        <span class="small text-muted-mf">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- ================= PAGINASI ================= --}}
            <div class="mt-3">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>

@endsection
