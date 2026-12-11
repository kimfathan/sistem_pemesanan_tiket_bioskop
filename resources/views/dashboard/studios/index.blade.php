@extends('layouts.admin')

@section('title', 'Studio & Kursi')

@section('content')

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Studio &amp; Kursi</h3>
            <p class="text-muted-mf small mb-0">
                Daftar ruang tayang beserta jumlah kursi yang tersedia.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.studios.create') }}" class="btn-red">
                <i class="bi bi-plus-lg"></i> Tambah Studio
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= DAFTAR STUDIO ================= --}}
    @if ($studios->isEmpty())
        <div class="mf-card">
            <x-empty-state icon="bi-grid-3x3" title="Belum ada studio"
                message="Tambahkan studio untuk mulai membuat jadwal tayang." />
        </div>
    @else
        <div class="row g-4">
            @foreach ($studios as $studio)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="mf-card h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="mb-1">{{ $studio->name }}</h5>
                                <span class="badge bg-dark">{{ $studio->code }}</span>
                            </div>
                            <i class="bi bi-grid-3x3" style="font-size: 26px; color: var(--mf-red);"></i>
                        </div>

                        <table class="table table-mf table-borderless">
                            <tbody>
                                <tr>
                                    <td class="text-muted-mf small">Jumlah Baris</td>
                                    <td class="text-end">{{ $studio->total_rows }} baris</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-mf small">Jumlah Kursi</td>
                                    <td class="text-end fw-semibold">{{ $studio->seats_count }} kursi</td>
                                </tr>
                                <tr>
                                    <td class="text-muted-mf small">Tipe Kursi</td>
                                    <td class="text-end">Regular, Premium, VIP</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.studios.edit', $studio) }}" class="btn btn-sm btn-outline-mf flex-fill">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('admin.studios.destroy', $studio) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-mf"
                                    onclick="return confirm({{ Js::from('Hapus studio ' . $studio->name . ' beserta kursinya?') }})">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
