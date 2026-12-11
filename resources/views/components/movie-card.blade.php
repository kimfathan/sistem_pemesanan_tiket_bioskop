{{--
    Komponen kartu film yang dipakai di halaman depan dan daftar film.

    Pemakaian:
        <x-movie-card :movie="$movie" />
--}}
@props(['movie'])

<a href="{{ route('movies.show', $movie->slug) }}" class="movie-card">

    <img src="{{ $movie->posterUrl() }}" alt="Poster {{ $movie->title }}">

    <div class="movie-info">
        <h5>{{ $movie->title }}</h5>

        <div class="movie-meta">
            <span class="rate">
                <i class="bi bi-star-fill"></i> {{ number_format((float) $movie->rating, 1) }}
            </span>
            <span>{{ $movie->duration_minutes }} menit</span>
        </div>

        <div class="mt-2">
            @foreach ($movie->genres->take(2) as $genre)
                <span class="badge-genre">{{ $genre->name }}</span>
            @endforeach
        </div>
    </div>

</a>
