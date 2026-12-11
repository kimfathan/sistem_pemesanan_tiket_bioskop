@extends('layouts.guest')

@section('title', 'Lupa Password')

@section('content')

    {{-- Penjelasan singkat --}}
    <p class="text-muted-mf small mb-4">
        Lupa password? Tidak masalah. Masukkan alamat email yang Anda gunakan saat mendaftar,
        lalu kami akan mengirim tautan untuk mengatur password baru.
    </p>

    {{-- Pesan flash dari server (tautan reset sudah terkirim / gagal) --}}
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

    {{-- Form kirim tautan reset password --}}
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        {{-- Alamat email --}}
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                value="{{ old('email') }}" required autofocus autocomplete="username"
                placeholder="nama@email.com">
        </div>

        <button type="submit" class="btn-red w-100">
            <i class="bi bi-envelope"></i> Kirim Tautan Reset Password
        </button>
    </form>

    {{-- Kembali ke halaman login --}}
    <p class="text-center small text-muted-mf mt-4 mb-0">
        <a href="{{ route('login') }}">
            <i class="bi bi-arrow-left"></i> Kembali ke halaman masuk
        </a>
    </p>

@endsection
