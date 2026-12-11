@extends('layouts.guest')

@section('title', 'Atur Password Baru')

@section('content')

    {{-- Judul halaman --}}
    <h5 class="fw-semibold mb-2" style="color:#fff;">Atur Password Baru</h5>
    <p class="text-muted-mf small mb-4">
        Masukkan password baru Anda. Setelah berhasil, Anda dapat masuk menggunakan password tersebut.
    </p>

    {{-- Pesan flash dari server --}}
    <x-alert />

    {{-- Daftar error validasi --}}
    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-triangle"></i> Periksa kembali isian Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form pengaturan password baru --}}
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        {{-- Token reset password (dikirim lewat URL) --}}
        <input type="hidden" name="token" value="{{ ($request ?? request())->route('token') }}">

        {{-- Alamat email --}}
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                value="{{ old('email', ($request ?? request())->email) }}" required autofocus autocomplete="username"
                placeholder="nama@email.com">
        </div>

        {{-- Password baru --}}
        <div class="mb-3">
            <label for="password">Password Baru</label>
            <input type="password" class="form-control" id="password" name="password"
                required autocomplete="new-password" placeholder="Minimal 8 karakter">
        </div>

        {{-- Konfirmasi password baru --}}
        <div class="mb-3">
            <label for="password_confirmation">Ulangi Password Baru</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                required autocomplete="new-password" placeholder="Ketik ulang password baru">
        </div>

        <button type="submit" class="btn-red w-100">
            <i class="bi bi-key"></i> Simpan Password Baru
        </button>
    </form>

@endsection
