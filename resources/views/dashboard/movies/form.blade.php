@extends('layouts.admin')

@section('title', $movie->exists ? 'Ubah Film' : 'Tambah Film')

@section('content')

    @php
        // Memastikan variabel galat validasi selalu tersedia.
        $errors ??= new \Illuminate\Support\ViewErrorBag;

        // Satu form dipakai untuk tambah dan ubah film.
        $aksi = $movie->exists ? route('admin.movies.update', $movie) : route('admin.movies.store');
        $statusTerpilih = old('status', $movie->status ?? 'draft');
        $genreTerpilih = old('genres', $selectedGenres ?? []);
    @endphp

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>{{ $movie->exists ? 'Ubah Film' : 'Tambah Film' }}</h3>
            <p class="text-muted-mf small mb-0">
                @if ($movie->exists)
                    Perbarui data film <span class="fw-semibold">{{ $movie->title }}</span>.
                @else
                    Isi data film lengkap, lalu pilih minimal satu genre.
                @endif
            </p>
        </div>
        <div>
            <a href="{{ route('admin.movies.index') }}" class="btn-outline-mf">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    {{-- ================= RINGKASAN ERROR VALIDASI ================= --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="fw-semibold mb-1">Periksa kembali data yang Anda isi:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ================= FORM FILM ================= --}}
    <form method="POST" action="{{ $aksi }}" enctype="multipart/form-data">
        @csrf
        @if ($movie->exists)
            @method('PUT')
        @endif

        <div class="row g-4">

            {{-- ================= KOLOM KIRI: DATA UTAMA ================= --}}
            <div class="col-12 col-lg-8">

                {{-- Data dasar film --}}
                <div class="mf-card mb-4">
                    <h5 class="mb-3">Data Dasar</h5>

                    <div class="mb-3">
                        <label for="title">Judul Film <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control"
                            value="{{ old('title', $movie->title) }}" required>
                        @error('title')
                            <div class="small text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="synopsis">Sinopsis</label>
                        <textarea name="synopsis" id="synopsis" rows="4" class="form-control">{{ old('synopsis', $movie->synopsis) }}</textarea>
                        @error('synopsis')
                            <div class="small text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="director">Sutradara</label>
                            <input type="text" name="director" id="director" class="form-control"
                                value="{{ old('director', $movie->director) }}">
                            @error('director')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="cast">Pemain</label>
                            <input type="text" name="cast" id="cast" class="form-control"
                                value="{{ old('cast', $movie->cast) }}" placeholder="Pisahkan dengan tanda koma">
                            @error('cast')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Detail numerik & tanggal --}}
                <div class="mf-card mb-4">
                    <h5 class="mb-3">Detail Film</h5>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="duration_minutes">Durasi (menit) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_minutes" id="duration_minutes" class="form-control"
                                min="30" max="400" value="{{ old('duration_minutes', $movie->duration_minutes) }}" required>
                            @error('duration_minutes')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="rating">Rating (0 - 10)</label>
                            <input type="number" name="rating" id="rating" class="form-control" step="0.1" min="0" max="10"
                                value="{{ old('rating', $movie->rating) }}">
                            @error('rating')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="release_date">Tanggal Rilis</label>
                            <input type="date" name="release_date" id="release_date" class="form-control"
                                value="{{ old('release_date', $movie->release_date?->format('Y-m-d')) }}">
                            @error('release_date')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Genre --}}
                <div class="mf-card mb-4">
                    <h5 class="mb-3">Genre <span class="text-danger">*</span></h5>

                    <div class="d-flex flex-wrap gap-3">
                        @foreach ($genres as $genre)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="genres[]" value="{{ $genre->id }}"
                                    id="genre-{{ $genre->id }}"
                                    @checked(in_array($genre->id, array_map('intval', $genreTerpilih)))>
                                <label class="form-check-label" for="genre-{{ $genre->id }}">{{ $genre->name }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('genres')
                        <div class="small text-danger mt-1">{{ $message }}</div>
                    @enderror
                    @error('genres.*')
                        <div class="small text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- ================= KOLOM KANAN: PENGATURAN ================= --}}
            <div class="col-12 col-lg-4">

                {{-- Poster --}}
                <div class="mf-card mb-4">
                    <h5 class="mb-3">Poster Film</h5>

                    @if ($movie->poster_path)
                        <div class="mb-3">
                            <img src="{{ $movie->posterUrl() }}" alt="Poster {{ $movie->title }}"
                                class="img-fluid rounded mb-2" style="max-height: 240px;">
                            <div class="small text-muted-mf">Poster saat ini. Unggah file baru untuk menggantinya.</div>
                        </div>
                    @endif

                    <input type="file" name="poster" id="poster" class="form-control" accept="image/*">
                    <div class="small text-muted-mf mt-1">Format JPG/PNG/WebP, maksimal 2MB.</div>
                    @error('poster')
                        <div class="small text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga & status --}}
                <div class="mf-card mb-4">
                    <h5 class="mb-3">Harga &amp; Status</h5>

                    <div class="mb-3">
                        <label for="price">Harga Tiket <span class="text-danger">*</span></label>
                        <input type="number" name="price" id="price" class="form-control" min="1000" max="1000000"
                            value="{{ old('price', $movie->price) }}" required>
                        @error('price')
                            <div class="small text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status">Status Tayang <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="draft" @selected($statusTerpilih === 'draft')>Draft</option>
                            <option value="playing" @selected($statusTerpilih === 'playing')>Sedang Tayang</option>
                            <option value="archived" @selected($statusTerpilih === 'archived')>Arsip</option>
                        </select>
                        @error('status')
                            <div class="small text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured"
                            @checked(old('is_featured', $movie->is_featured))>
                        <label class="form-check-label" for="is_featured">Tampilkan sebagai Film Unggulan</label>
                    </div>
                </div>

                {{-- Trailer --}}
                <div class="mf-card mb-4">
                    <h5 class="mb-3">Trailer</h5>

                    <label for="trailer_url">Link Trailer (YouTube / URL)</label>
                    <input type="url" name="trailer_url" id="trailer_url" class="form-control"
                        value="{{ old('trailer_url', $movie->trailer_url) }}" placeholder="https://youtube.com/watch?v=...">
                    @error('trailer_url')
                        <div class="small text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol simpan --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-red flex-fill">
                        <i class="bi bi-check-lg"></i> {{ $movie->exists ? 'Simpan Perubahan' : 'Simpan Film' }}
                    </button>
                    <a href="{{ route('admin.movies.index') }}" class="btn-outline-mf">Batal</a>
                </div>
            </div>
        </div>
    </form>

@endsection
