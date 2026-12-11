@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Pengguna</h3>
            <p class="text-muted-mf small mb-0">
                Kelola akun admin, kasir, dan penonton yang terdaftar di sistem.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.users.create') }}" class="btn-red">
                <i class="bi bi-plus-lg"></i> Tambah User
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= TABEL PENGGUNA ================= --}}
    <div class="mf-card">
        @if ($users->isEmpty())
            <x-empty-state icon="bi-people" title="Belum ada pengguna"
                message="Tambahkan pengguna baru untuk memperbesar data kasir." />
        @else
            <div class="table-responsive">
                <table class="table table-mf align-middle">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Nomor HP</th>
                            <th>Transaksi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $user->name }}
                                    @if ($user->id === auth()->id())
                                        <span class="badge bg-info ms-1">Anda</span>
                                    @endif
                                </td>
                                <td class="text-muted-mf small">{{ $user->email }}</td>
                                <td>
                                    @if ($user->isAdmin())
                                        <span class="badge bg-danger">Admin</span>
                                    @elseif ($user->isKasir())
                                        <span class="badge bg-warning">Kasir</span>
                                    @else
                                        <span class="badge bg-secondary">Penonton</span>
                                    @endif
                                </td>
                                <td>{{ $user->phone ?: '-' }}</td>
                                <td>{{ $user->bookings_count }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-mf">
                                            Edit
                                        </a>

                                        {{-- Admin tidak boleh menghapus akunnya sendiri --}}
                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-mf"
                                                    onclick="return confirm({{ Js::from('Hapus user ' . $user->name . '?') }})">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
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
