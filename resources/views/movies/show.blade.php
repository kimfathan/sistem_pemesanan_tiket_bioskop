@extends('layouts.app')

@section('title', $movie->title . ' - ' . config('app.name'))

@section('content')

    {{-- ================= HEADER / HERO FILM ================= --}}
    <section class="hero">
        <div class="container">

            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb small mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('movies.index') }}">Now Showing</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $movie->title }}</li>
                </ol>
            </nav>

            <div class="row align-items-center g-5">

                {{-- Poster film --}}
                <div class="col-lg-4">
                    <img src="{{ $movie->posterUrl() }}" alt="Poster {{ $movie->title }}" class="hero-poster">
                </div>

                {{-- Informasi utama film --}}
                <div class="col-lg-8">
                    <span class="badge-genre">SEDANG TAYANG</span>

                    <h1 class="mt-2">{{ $movie->title }}</h1>

                    <div class="mt-2">
                        @forelse ($movie->genres as $genre)
                            <span class="badge-genre">{{ $genre->name }}</span>
                        @empty
                            <span class="text-muted-mf small">Tanpa genre</span>
                        @endforelse
                    </div>

                    <div class="rating my-3">
                        <i class="bi bi-star-fill"></i> {{ number_format((float) $movie->rating, 1) }} / 10
                        <span class="text-muted-mf small ms-2">Harga mulai {{ 'Rp' . number_format($movie->price) }}</span>
                    </div>

                    <div class="d-flex flex-wrap gap-3 small text-muted-mf mb-4">
                        <span><i class="bi bi-person"></i> Sutradara: {{ $movie->director ?: '-' }}</span>
                        <span><i class="bi bi-people"></i> Cast: {{ $movie->cast ?: '-' }}</span>
                        <span><i class="bi bi-clock"></i> {{ $movie->duration_minutes }} menit</span>
                        <span><i class="bi bi-calendar3"></i> {{ $movie->release_date?->format('d M Y') }}</span>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('showtimes.index', ['movie' => $movie->id]) }}" class="btn-red">
                            <i class="bi bi-ticket-perforated"></i> Pesan Tiket
                        </a>
                        <a href="{{ route('movies.index') }}" class="btn-outline-mf">
                            <i class="bi bi-film"></i> Semua Film
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= NOTIFIKASI ================= --}}
    <div class="container pt-4">
        <x-alert />
    </div>

    {{-- ================= SINOPSIS ================= --}}
    <section class="pb-4">
        <div class="container">
            <div class="mf-card">
                <div class="section-label mb-2">Sinopsis</div>
                <p class="mb-0 text-muted-mf">{{ $movie->synopsis ?: 'Sinopsis untuk film ini belum tersedia.' }}</p>
            </div>
        </div>
    </section>

    {{-- ================= JADWAL TAYANG TERDEKAT ================= --}}
    @php
        // Ambil maksimal 8 jadwal yang belum dimulai, diurutkan dari yang paling awal.
        $upcomingShowtimes = $movie->showtimes->where('starts_at', '>', now())->sortBy('starts_at')->take(8);
    @endphp

    <section class="pb-5">
        <div class="container">

            <h2 class="section-title">Jadwal <span>Tayang</span></h2>

            @forelse ($upcomingShowtimes as $showtime)
                <div class="mf-card mb-3">
                    <div class="row align-items-center g-3">

                        <div class="col-md-3">
                            <div class="fw-semibold text-white">
                                {{ $showtime->starts_at->format('D, d M Y') }}
                            </div>
                            <div class="small text-muted-mf">
                                {{ $showtime->starts_at->format('H:i') }} WIB
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="small text-muted-mf">Studio</div>
                            <div class="fw-semibold">{{ $showtime->studio->name ?? '-' }}</div>
                        </div>

                        <div class="col-md-3">
                            <div class="small text-muted-mf">Harga</div>
                            <div class="price-tag">{{ 'Rp' . number_format($showtime->price) }}</div>
                        </div>

                        <div class="col-md-3 text-md-end">
                            @auth
                                <a href="{{ route('booking.seats', $showtime->id) }}" class="btn-red">
                                    <i class="bi bi-ticket-perforated"></i> Pilih Kursi
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-red">
                                    <i class="bi bi-box-arrow-in-right"></i> Login untuk Pesan
                                </a>
                            @endauth
                        </div>

                    </div>
                </div>
            @empty
                <x-empty-state icon="bi-calendar-x"
                    title="Belum ada jadwal"
                    message="Jadwal tayang untuk film ini belum tersedia. Silakan cek halaman jadwal." />
            @endforelse

        </div>
    </section>

    {{-- ================= ULASAN PENONTON ================= --}}
    <section class="pb-5">
        <div class="container">

            <h2 class="section-title">Ulasan <span>Penonton</span></h2>

            @forelse ($reviews as $review)
                <div class="mf-card mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="fw-semibold text-white">{{ $review->user->name ?? 'Anonim' }}</div>
                            <div class="small text-muted-mf">{{ $review->created_at->format('d M Y') }}</div>
                        </div>

                        {{-- Rating ulasan skala 1 sampai 5 --}}
                        <div class="text-warning">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= (int) $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                            <span class="small text-muted-mf ms-1">({{ (int) $review->rating }}/5)</span>
                        </div>
                    </div>

                    <p class="mb-0 text-muted-mf">{{ $review->comment }}</p>
                </div>
            @empty
                <x-empty-state icon="bi-chat-left-text"
                    title="Belum ada ulasan"
                    message="Belum ada ulasan untuk film ini. Jadilah yang pertama memberikan penilaian." />
            @endforelse

        </div>
    </section>

@endsection
