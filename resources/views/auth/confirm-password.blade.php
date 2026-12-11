@extends('layouts.guest')

@section('title', 'Konfirmasi Password')

@section('content')

    {{-- Penjelasan konfirmasi password --}}
    <h5 class="fw-semibold mb-2" style="color:#fff;">Konfirmasi Password</h5>
    <p class="text-muted-mf small mb-4">
        Ini adalah area aman aplikasi. Mohon konfirmasi password Anda sebelum melanjutkan.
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

    {{-- Form konfirmasi password --}}
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        {{-- Password --}}
        <div class="mb-3">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password"
                required autocomplete="current-password" autofocus
                placeholder="Masukkan password Anda">
        </div>

        <button type="submit" class="btn-red w-100">
            <i class="bi bi-shield-check"></i> Konfirmasi Password
        </button>
    </form>

@endsection
