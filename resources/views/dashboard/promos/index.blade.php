@extends('layouts.admin')

@section('title', 'Promo')

@section('content')

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Promo &amp; Diskon</h3>
            <p class="text-muted-mf small mb-0">
                Kelola kode promo beserta kuota dan periode berlakunya.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.promos.create') }}" class="btn-red">
                <i class="bi bi-plus-lg"></i> Tambah Promo
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= TABEL PROMO ================= --}}
    <div class="mf-card">
        @if ($promos->isEmpty())
            <x-empty-state icon="bi-percent" title="Belum ada promo"
                message="Tambahkan promo agar pemesan bisa memakai kode diskon." />
        @else
            <div class="table-responsive">
                <table class="table table-mf align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Diskon</th>
                            <th>Min. Belanja</th>
                            <th>Kuota</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($promos as $promo)
                            <tr>
                                <td><span class="badge bg-danger">{{ $promo->code }}</span></td>
                                <td class="fw-semibold">{{ $promo->name }}</td>
                                <td>
                                    {{ $promo->discount_percent }}%
                                    @if ($promo->max_discount > 0)
                                        <div class="small text-muted-mf">maks. Rp {{ number_format($promo->max_discount) }}</div>
                                    @endif
                                </td>
                                <td>Rp {{ number_format($promo->min_total) }}</td>
                                <td>
                                    {{ $promo->used_count }} / {{ $promo->quota ?: '∞' }}
                                    <div class="small text-muted-mf">{{ $promo->bookings_count }} transaksi</div>
                                </td>
                                <td class="small text-muted-mf">
                                    {{ $promo->starts_at?->format('d/m/Y') ?? '-' }}
                                    s/d
                                    {{ $promo->ends_at?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td>
                                    @if ($promo->isUsable())
                                        <span class="badge bg-success">Aktif</span>
                                    @elseif (! $promo->is_active)
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @else
                                        <span class="badge bg-warning">Tidak Berlaku</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('admin.promos.edit', $promo) }}" class="btn btn-sm btn-outline-mf">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-mf"
                                                onclick="return confirm({{ Js::from('Hapus promo ' . $promo->code . '?') }})">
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
