@extends('layouts.admin')

@section('title', 'Jadwal Tayang')

@section('content')

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Jadwal Tayang</h3>
            <p class="text-muted-mf small mb-0">
                Atur waktu tayang setiap film di setiap studio.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.showtimes.create') }}" class="btn-red">
                <i class="bi bi-plus-lg"></i> Tambah Jadwal
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= TABEL JADWAL ================= --}}
    <div class="mf-card">
        @if ($showtimes->isEmpty())
            <x-empty-state icon="bi-calendar-week" title="Belum ada jadwal"
                message="Tambahkan jadwal tayang agar tiket bisa dipesan." />
        @else
            <div class="table-responsive">
                <table class="table table-mf align-middle">
                    <thead>
                        <tr>
                            <th>Film</th>
                            <th>Studio</th>
                            <th>Tanggal / Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($showtimes as $showtime)
                            <tr>
                                <td class="fw-semibold">{{ $showtime->movie?->title ?? '-' }}</td>
                                <td>{{ $showtime->studio?->name ?? '-' }}</td>
                                <td>{{ $showtime->starts_at->format('d/m/Y H:i') }}</td>
                                <td class="text-muted-mf">{{ $showtime->ends_at->format('d/m/Y H:i') }}</td>
                                <td class="price-tag">Rp {{ number_format($showtime->price) }}</td>
                                <td>
                                    @if ($showtime->status === 'playing')
                                        <span class="badge bg-success">Sedang Tayang</span>
                                    @elseif ($showtime->status === 'scheduled')
                                        <span class="badge bg-primary">Terjadwal</span>
                                    @elseif ($showtime->status === 'finished')
                                        <span class="badge bg-secondary">Selesai</span>
                                    @else
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('admin.showtimes.edit', $showtime) }}" class="btn btn-sm btn-outline-mf">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('admin.showtimes.destroy', $showtime) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-mf"
                                                onclick="return confirm({{ Js::from('Hapus jadwal tayang ' . ($showtime->movie?->title ?? 'film ini') . '?') }})">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
