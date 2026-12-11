@extends('layouts.app')

@section('title', 'Beranda - ' . config('app.name'))

@section('content')

    {{-- ================= HERO / BANNER FILM UNGGULAN ================= --}}
    @if ($featured)
        <section class="hero">
            <div class="container">
                <div class="row align-items-center g-5">

                    <div class="col-lg-7">
                        <span class="badge-genre">FILM UNGGULAN</span>

                        <h1>{{ $featured->title }}</h1>

                        <div class="mt-2">
                            @foreach ($featured->genres as $genre)
                                <span class="badge-genre">{{ $genre->name }}</span>
                            @endforeach
                        </div>

                        <p class="desc mt-3">{{ $featured->synopsis }}</p>

                        <div class="d-flex gap-3 align-items-center my-3 small text-muted-mf">
                            <span><i class="bi bi-clock"></i> {{ $featured->duration_minutes }} menit</span>
                            <span><i class="bi bi-calendar3"></i> {{ $featured->release_date?->format('d M Y') }}</span>
                            <span><i class="bi bi-person"></i> {{ $featured->director }}</span>
                        </div>

                        <div class="rating mb-4">
                            <i class="bi bi-star-fill"></i> {{ number_format((float) $featured->rating, 1) }} / 10
                            <span class="text-muted-mf small ms-2">Harga mulai {{ 'Rp' . number_format($featured->price) }}</span>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('movies.show', $featured->slug) }}" class="btn-red">
                                <i class="bi bi-info-circle"></i> Lihat Detail
                            </a>
                            <a href="{{ route('showtimes.index') }}" class="btn-outline-mf">
                                <i class="bi bi-calendar-week"></i> Lihat Jadwal
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <img src="{{ $featured->posterUrl() }}" alt="{{ $featured->title }}" class="hero-poster">
                    </div>

                </div>
            </div>
        </section>
    @endif

    {{-- ================= FILM SEDANG TAYANG ================= --}}
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Now <span>Showing</span></h2>

            <div class="row g-4">
                @forelse ($movies as $movie)
                    <div class="col-sm-6 col-lg-3">
                        <x-movie-card :movie="$movie" />
                    </div>
                @empty
                    <div class="col-12">
                        <x-empty-state title="Belum ada film" message="Admin belum menambahkan film." />
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================= JADWAL TERDEKAT ================= --}}
    <section class="py-4">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="section-title mb-0">Jadwal <span>Terdekat</span></h2>
                <a href="{{ route('showtimes.index') }}" class="btn-outline-mf">Lihat Semua</a>
            </div>

            <div class="row g-3">
                @forelse ($upcomingShowtimes as $showtime)
                    <div class="col-md-6 col-lg-4">
                        <div class="mf-card h-100">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="fw-semibold">{{ $showtime->movie->title }}</div>
                                    <div class="small text-muted-mf">{{ $showtime->studio->name }}</div>
                                </div>
                                <div class="price-tag">{{ 'Rp' . number_format($showtime->price) }}</div>
                            </div>

                            <div class="small text-muted-mf mb-3">
                                <i class="bi bi-calendar-event"></i>
                                {{ $showtime->starts_at->format('D, d M Y') }} &mdash;
                                {{ $showtime->starts_at->format('H:i') }} WIB
                            </div>

                            @auth
                                <a href="{{ route('booking.seats', $showtime->id) }}" class="btn-red w-100">
                                    <i class="bi bi-ticket-perforated"></i> Pesan Tiket
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-red w-100">
                                    <i class="bi bi-box-arrow-in-right"></i> Login untuk Pesan
                                </a>
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <x-empty-state title="Belum ada jadwal" message="Jadwal tayang akan tampil di sini." />
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================= PROMO ================= --}}
    @if ($promos->isNotEmpty())
        <section class="py-5">
            <div class="container">
                <h2 class="section-title">Promo <span>Terkini</span></h2>

                <div class="row g-4">
                    @foreach ($promos as $promo)
                        <div class="col-md-4">
                            <div class="mf-card h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="fw-semibold">{{ $promo->name }}</div>
                                    <div class="price-tag">
                                        {{ $promo->discount_percent > 0 ? $promo->discount_percent . '%' : 'Rp' . number_format($promo->max_discount) }}
                                    </div>
                                </div>

                                <p class="small text-muted-mf mb-3">{{ $promo->description }}</p>

                                <div class="d-flex justify-content-between align-items-center">
                                    <code class="badge-genre">{{ $promo->code }}</code>
                                    <span class="small text-muted-mf">
                                        Berlaku s/d {{ $promo->ends_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
