@extends('layouts.app')

@section('title', 'Now Showing - ' . config('app.name'))

@section('content')

    {{-- ================= JUDUL HALAMAN & BREADCRUMB ================= --}}
    <section class="py-4">
        <div class="container">

            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb small mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Now Showing</li>
                </ol>
            </nav>

            <h1 class="section-title">Now <span>Showing</span></h1>
            <p class="text-muted-mf mb-0">
                Daftar film yang sedang tayang di seluruh studio MultiFlex. Gunakan filter untuk mencari film
                berdasarkan judul atau genre.
            </p>

        </div>
    </section>

    {{-- ================= NOTIFIKASI ================= --}}
    <div class="container">
        <x-alert />
    </div>

    {{-- ================= FILTER PENCARIAN & GENRE ================= --}}
    <section class="pb-3">
        <div class="container">
            <form action="{{ route('movies.index') }}" method="GET" class="mf-card">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label for="search">Cari Film</label>
                        <input type="text" name="search" id="search" class="form-control"
                            value="{{ $search }}" placeholder="Contoh: Interstellar">
                    </div>

                    <div class="col-md-4">
                        <label for="genre">Genre</label>
                        <select name="genre" id="genre" class="form-select">
                            <option value="">Semua Genre</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}" @selected((string) $genreId === (string) $genre->id)>
                                    {{ $genre->name }} ({{ $genre->movies_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn-red flex-fill">
                            <i class="bi bi-funnel"></i> Terapkan
                        </button>
                        <a href="{{ route('movies.index') }}" class="btn-outline-mf">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </section>

    {{-- ================= DAFTAR FILM ================= --}}
    <section class="pb-5">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="section-label">Jumlah film ditemukan</span>
                <span class="text-muted-mf small">{{ $movies->total() }} film</span>
            </div>

            <div class="row g-4">
                @forelse ($movies as $movie)
                    <div class="col-sm-6 col-lg-4 col-md-4">
                        <x-movie-card :movie="$movie" />
                    </div>
                @empty
                    <div class="col-12">
                        <x-empty-state icon="bi-film"
                            title="Film tidak ditemukan"
                            message="Coba kata kunci lain atau reset filter untuk melihat semua film." />
                    </div>
                @endforelse
            </div>

            {{-- ================= PAGINASI ================= --}}
            @if ($movies->hasPages())
                <div class="mt-4">
                    {{ $movies->links() }}
                </div>
            @endif

        </div>
    </section>

@endsection
