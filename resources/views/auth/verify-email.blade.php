@extends('layouts.guest')

@section('title', 'Verifikasi Email')

@section('content')

    {{-- Penjelasan verifikasi email --}}
    <h5 class="fw-semibold mb-2" style="color:#fff;">Verifikasi Alamat Email</h5>
    <p class="text-muted-mf small mb-4">
        Terima kasih sudah mendaftar! Sebelum mulai, mohon verifikasi alamat email Anda dengan
        membuka tautan yang kami kirimkan. Jika email belum diterima, kami dapat mengirim ulang.
    </p>

    {{-- Notifikasi tautan verifikasi sudah dikirim --}}
    @if (session('status') == 'verification-link-sent')
        <x-alert type="success"
            message="Tautan verifikasi baru telah dikirim ke alamat email yang Anda gunakan saat pendaftaran." />
    @else
        {{-- Pesan flash lain dari server --}}
        <x-alert />
    @endif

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

    {{-- Kirim ulang email verifikasi --}}
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-red w-100">
            <i class="bi bi-envelope-arrow-up"></i> Kirim Ulang Email Verifikasi
        </button>
    </form>

    {{-- Keluar dari akun --}}
    <form method="POST" action="{{ route('logout') }}" class="text-center mt-3">
        @csrf
        <button type="submit" class="btn-outline-mf">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </button>
    </form>

@endsection
