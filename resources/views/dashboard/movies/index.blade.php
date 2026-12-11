@extends('layouts.admin')

@section('title', 'Kelola Film')

@section('content')

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>Kelola Film</h3>
            <p class="text-muted-mf small mb-0">
                Tambah, ubah, dan hapus film yang Diputar di bioskop.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.movies.create') }}" class="btn-red">
                <i class="bi bi-plus-lg"></i> Tambah Film
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= PENCARIAN ================= --}}
    <div class="mf-card mb-4">
        <form action="{{ route('admin.movies.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-9">
                    <label for="search">Cari Film</label>
                    <input type="text" name="search" id="search" class="form-control" value="{{ $search }}"
                        placeholder="Contoh: Interstellar">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn-red flex-fill">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('admin.movies.index') }}" class="btn-outline-mf">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- ================= TABEL FILM ================= --}}
    <div class="mf-card">
        @if ($movies->isEmpty())
            <x-empty-state icon="bi-film" title="Belum ada film"
                message="Tambahkan film pertama untuk mulai membuat jadwal tayang." />
        @else
            <div class="table-responsive">
                <table class="table table-mf align-middle">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Genre</th>
                            <th>Durasi</th>
                            <th>Rating</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movies as $movie)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $movie->posterUrl() }}" alt="{{ $movie->title }}"
                                            style="width: 40px; height: 56px; object-fit: cover; border-radius: 6px;">
                                        <div>
                                            <div class="fw-semibold">{{ $movie->title }}</div>
                                            <div class="small text-muted-mf">
                                                {{ $movie->director ?: 'Sutradara belum diisi' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @forelse ($movie->genres as $genre)
                                        <span class="badge-genre">{{ $genre->name }}</span>
                                    @empty
                                        <span class="small text-muted-mf">-</span>
                                    @endforelse
                                </td>
                                <td>{{ $movie->duration_minutes }} menit</td>
                                <td>
                                    <span style="color: #ffc107;">
                                        <i class="bi bi-star-fill"></i> {{ number_format((float) $movie->rating, 1) }}
                                    </span>
                                </td>
                                <td class="price-tag">Rp {{ number_format($movie->price) }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $movie->statusLabel() }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-sm btn-outline-mf">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('admin.movies.destroy', $movie) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-mf"
                                                onclick="return confirm({{ Js::from('Hapus film ' . $movie->title . '?') }})">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
