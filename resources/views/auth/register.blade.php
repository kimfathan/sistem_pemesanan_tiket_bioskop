@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')

    <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
    <p class="text-muted-mf small mb-4">Gratis, hanya butuh satu menit.</p>

    <x-alert />

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name">Nama Lengkap</label>
            <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required
                autofocus placeholder="Nama lengkap Anda">
        </div>

        <div class="mb-3">
            <label for="email">Email</label>
            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required
                placeholder="nama@email.com">
        </div>

        <div class="mb-3">
            <label for="password">Password</label>
            <input id="password" type="password" class="form-control" name="password" required
                placeholder="Minimal 8 karakter">
        </div>

        <div class="mb-3">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" class="form-control" name="password_confirmation"
                required placeholder="Ulangi password">
        </div>

        <button type="submit" class="btn-red w-100 mb-3">Daftar</button>

        <p class="text-center small text-muted-mf mb-0">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </form>

@endsection
