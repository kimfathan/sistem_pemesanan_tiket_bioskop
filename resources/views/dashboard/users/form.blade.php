@extends('layouts.admin')

@section('title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')

    @php
        // Memastikan variabel galat validasi selalu tersedia.
        $errors ??= new \Illuminate\Support\ViewErrorBag;

        // Satu form dipakai untuk tambah dan ubah pengguna.
        $aksi = $user->exists ? route('admin.users.update', $user) : route('admin.users.store');
        $roleTerpilih = old('role', $user->role ?? 'penonton');
    @endphp

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>{{ $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h3>
            <p class="text-muted-mf small mb-0">
                @if ($user->exists)
                    Perbarui data akun {{ $user->name }}.
                @else
                    Buat akun baru untuk admin, kasir, atau penonton.
                @endif
            </p>
        </div>
        <div>
            <a href="{{ route('admin.users.index') }}" class="btn-outline-mf">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= RINGKASAN ERROR VALIDASI ================= --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="fw-semibold mb-1">Periksa kembali data yang Anda isi:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ================= FORM PENGGUNA ================= --}}
    <form method="POST" action="{{ $aksi }}">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="mf-card">
                    <h5 class="mb-3">Data Akun</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}"
                                required>
                            @error('name')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" class="form-control"
                                value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="role">Role <span class="text-danger">*</span></label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="admin" @selected($roleTerpilih === 'admin')>Admin</option>
                                <option value="kasir" @selected($roleTerpilih === 'kasir')>Kasir</option>
                                <option value="penonton" @selected($roleTerpilih === 'penonton')>Penonton</option>
                            </select>
                            @error('role')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone">Nomor HP</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}"
                                placeholder="Contoh: 08123456789">
                            @error('phone')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address">Alamat</label>
                            <textarea name="address" id="address" rows="3" class="form-control">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="mf-card mb-4">
                    <h5 class="mb-3">Password</h5>

                    <div class="mb-3">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control" autocomplete="new-password">
                        @error('password')
                            <div class="small text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                            autocomplete="new-password">
                    </div>

                    <div class="small text-muted-mf">
                        @if ($user->exists)
                            Kosongkan kedua kolom password bila tidak ingin mengubah password lama
                            (minimal 8 karakter).
                        @else
                            Password wajib diisi, minimal 8 karakter.
                        @endif
                    </div>
                </div>

                <div class="mf-card">
                    <h5 class="mb-3">Simpan</h5>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-red flex-fill">
                            <i class="bi bi-check-lg"></i> {{ $user->exists ? 'Simpan Perubahan' : 'Simpan User' }}
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn-outline-mf">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection
