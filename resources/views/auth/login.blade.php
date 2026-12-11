@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')

    <h4 class="fw-bold mb-1">Masuk ke Akun</h4>
    <p class="text-muted-mf small mb-4">Gunakan email dan password Anda untuk melanjutkan.</p>

    {{-- Pesan error / session --}}
    <x-alert />

    {{-- Error validasi dari server (dari LoginRequest) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email">Email</label>
            <input id="email" type="email" class="form-control" name="email"
                value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
        </div>

        <div class="mb-3">
            <label for="password">Password</label>
            <input id="password" type="password" class="form-control" name="password" required
                placeholder="Minimal 8 karakter">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="remember" id="remember"
                {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label text-muted-mf" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn-red w-100 mb-3">Masuk</button>

        <div class="text-center small">
            <a href="{{ route('password.request') }}" class="text-muted-mf">Lupa password?</a>
        </div>

        <hr class="my-4" style="border-color: var(--mf-border);">

        <p class="text-center small text-muted-mf mb-0">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </p>
    </form>

    {{-- Akun pengujian (berguna untuk demo) --}}
    <div class="mf-card mt-4 p-3">
        <div class="section-label mb-2">Akun Pengujian</div>
        <div class="small text-muted-mf">
            Admin: admin@bioskop.test<br>
            Kasir: kasir@bioskop.test<br>
            Penonton: penonton@bioskop.test<br>
            Password: <code>password</code>
        </div>
    </div>

@endsection
