@extends('layouts.app')

@section('title', 'E-Ticket ' . $ticket->ticket_code . ' - ' . config('app.name'))

@section('content')

<div class="container py-5">

    {{-- Judul halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="section-title mb-1">E-<span>Ticket</span></h1>
            <p class="text-muted-mf mb-0 small">
                Tunjukkan tiket ini di pintu masuk studio.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('booking.my') }}" class="btn-outline-mf">
                <i class="bi bi-arrow-left"></i> Tiket Saya
            </a>
            <button type="button" class="btn-red" onclick="window.print()">
                <i class="bi bi-printer"></i> Cetak Tiket
            </button>
        </div>
    </div>

    {{-- Pesan flash (sukses / error) --}}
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

    {{-- ============ TIKET CETAK ============ --}}
    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-6">

            <div class="eticket shadow">

                {{-- Kepala tiket: judul film --}}
                <div class="et-head">
                    <div class="small text-uppercase" style="opacity:.85;">E-Ticket</div>
                    <h4 class="mb-0 mt-1">{{ $ticket->movie_title }}</h4>
                </div>

                {{-- Isi tiket --}}
                <div class="et-body">

                    {{-- Kode tiket --}}
                    <div class="text-center mb-3">
                        <div class="small" style="color:#777;">Kode Tiket</div>
                        <div class="et-code">{{ $ticket->ticket_code }}</div>
                    </div>

                    {{-- Detail tiket --}}
                    <div class="et-row">
                        <span>Film</span>
                        <span class="fw-semibold text-end">{{ $ticket->movie_title }}</span>
                    </div>

                    <div class="et-row">
                        <span>Jadwal</span>
                        <span class="text-end">{{ $ticket->showtime_at->format('d M Y H:i') }} WIB</span>
                    </div>

                    <div class="et-row">
                        <span>Studio</span>
                        <span class="text-end">{{ $ticket->booking->showtime->studio->name }}</span>
                    </div>

                    <div class="et-row">
                        <span>Kursi</span>
                        <span class="text-end fw-semibold">{{ $ticket->seat_code }}</span>
                    </div>

                    <div class="et-row">
                        <span>Nama</span>
                        <span class="text-end">{{ $ticket->user->name }}</span>
                    </div>

                    <div class="et-row">
                        <span>Harga</span>
                        <span class="text-end">{{ 'Rp' . number_format($ticket->price) }}</span>
                    </div>

                    <div class="et-row" style="border-bottom:none;">
                        <span>Status</span>
                        <span class="text-end fw-semibold">
                            {{ $ticket->status == 'issued' ? 'Aktif' : ucfirst($ticket->status) }}
                        </span>
                    </div>

                    {{-- Catatan pengambilan tiket di pintu masuk --}}
                    <div class="text-center mt-3 pt-3" style="border-top:1px dashed #ddd;">
                        <p class="small mb-0" style="color:#777;">
                            <i class="bi bi-info-circle"></i>
                            Tiket ini wajib ditampilkan di pintu masuk. Satu tiket hanya dapat
                            digunakan satu kali.
                        </p>
                    </div>

                </div>

            </div>

            {{-- Kode booking sebagai acuan --}}
            <p class="text-center small text-muted-mf mt-3 mb-0">
                Kode booking <strong>{{ $ticket->booking->booking_code }}</strong>
                &mdash; transaksi atas nama {{ $ticket->user->name }}
            </p>

        </div>

    </div>

</div>

@endsection
