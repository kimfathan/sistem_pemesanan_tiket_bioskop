@extends('layouts.app')

@section('title', 'Jadwal Tayang - ' . config('app.name'))

@section('content')

    {{-- ================= JUDUL HALAMAN & BREADCRUMB ================= --}}
    <section class="py-4">
        <div class="container">

            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb small mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Jadwal Tayang</li>
                </ol>
            </nav>

            <h1 class="section-title">Jadwal <span>Tayang</span></h1>
            <p class="text-muted-mf mb-0">
                Pilih tanggal dan film yang ingin ditonton, lalu langsung pesan kursinya.
            </p>

        </div>
    </section>

    {{-- ================= NOTIFIKASI ================= --}}
    <div class="container">
        <x-alert />
    </div>

    {{-- ================= PILIH TANGGAL ================= --}}
    <section class="pb-3">
        <div class="container">
            <div class="section-label mb-2">Pilih Tanggal</div>

            <div class="d-flex flex-wrap gap-2">
                @forelse ($dates as $d)
                    <a href="{{ route('showtimes.index', ['date' => $d->tanggal]) }}"
                        class="btn {{ $d->tanggal === $date ? 'btn-red' : 'btn-outline-mf' }}">
                        {{ \Illuminate\Support\Carbon::parse($d->tanggal)->format('D, d M') }}
                        <span class="ms-1">({{ $d->jumlah }})</span>
                    </a>
                @empty
                    <span class="text-muted-mf small">Belum ada jadwal tayang untuk beberapa hari ke depan.</span>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================= FILTER TANGGAL & FILM ================= --}}
    <section class="pb-4">
        <div class="container">
            <form action="{{ route('showtimes.index') }}" method="GET" class="mf-card">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label for="date">Tanggal</label>
                        <input type="date" name="date" id="date" class="form-control" value="{{ $date }}">
                    </div>

                    <div class="col-md-5">
                        <label for="movie">Film</label>
                        <select name="movie" id="movie" class="form-select">
                            <option value="">Semua Film</option>
                            @foreach ($movies as $movie)
                                <option value="{{ $movie->id }}" @selected((string) $movieId === (string) $movie->id)>
                                    {{ $movie->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn-red flex-fill">
                            <i class="bi bi-funnel"></i> Terapkan
                        </button>
                        <a href="{{ route('showtimes.index') }}" class="btn-outline-mf">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </section>

    {{-- ================= DAFTAR JADWAL (DIKELOMPOKKAN PER WAKTU) ================= --}}
    @php
        // Kelompokkan jadwal berdasarkan jam tayang supaya mudah dipindai.
        $slots = [];

        foreach ($showtimes as $showtime) {
            $hour = (int) $showtime->starts_at->format('G');

            if ($hour < 12) {
                $key = 'Pagi (Sebelum 12.00)';
            } elseif ($hour < 16) {
                $key = 'Siang (12.00 - 15.59)';
            } elseif ($hour < 19) {
                $key = 'Sore (16.00 - 18.59)';
            } else {
                $key = 'Malam (19.00 - 23.59)';
            }

            $slots[$key][] = $showtime;
        }
    @endphp

    <section class="pb-5">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="section-label">
                    {{ \Illuminate\Support\Carbon::parse($date)->format('l, d F Y') }}
                </span>
                <span class="text-muted-mf small">{{ $showtimes->count() }} jadwal</span>
            </div>

            @if ($showtimes->isEmpty())
                <x-empty-state icon="bi-calendar-x"
                    title="Belum ada jadwal"
                    message="Belum ada film yang tayang pada tanggal ini. Coba pilih tanggal lain." />
            @else
                @foreach ($slots as $label => $items)
                    <h3 class="section-title mt-4">{{ $label }}</h3>

                    @foreach ($items as $showtime)
                        <div class="mf-card mb-3">
                            <div class="row align-items-center g-3">

                                <div class="col-md-4">
                                    <div class="fw-semibold text-white">{{ $showtime->movie->title }}</div>
                                    <div class="small text-muted-mf">
                                        <i class="bi bi-geo-alt"></i> {{ $showtime->studio->name ?? '-' }}
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="small text-muted-mf">Waktu Tayang</div>
                                    <div class="fw-semibold">{{ $showtime->starts_at->format('H:i') }} WIB</div>
                                </div>

                                <div class="col-md-2">
                                    <div class="small text-muted-mf">Harga</div>
                                    <div class="price-tag">{{ 'Rp' . number_format($showtime->price) }}</div>
                                </div>

                                <div class="col-md-4 text-md-end">
                                    @guest
                                        <a href="{{ route('login') }}" class="btn-red">
                                            <i class="bi bi-box-arrow-in-right"></i> Login untuk Pesan
                                        </a>
                                    @else
                                        <a href="{{ route('booking.seats', $showtime->id) }}" class="btn-red">
                                            <i class="bi bi-ticket-perforated"></i> Pesan Tiket
                                        </a>
                                    @endguest
                                </div>

                            </div>
                        </div>
                    @endforeach
                @endforeach
            @endif

        </div>
    </section>

@endsection
