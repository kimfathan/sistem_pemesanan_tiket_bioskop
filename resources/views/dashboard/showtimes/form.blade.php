@extends('layouts.admin')

@section('title', $showtime->exists ? 'Ubah Jadwal' : 'Tambah Jadwal')

@section('content')

    @php
        // Memastikan variabel galat validasi selalu tersedia.
        $errors ??= new \Illuminate\Support\ViewErrorBag;

        // Satu form dipakai untuk tambah dan ubah jadwal.
        $aksi = $showtime->exists ? route('admin.showtimes.update', $showtime) : route('admin.showtimes.store');

        // Nilai input datetime-local harus berformat Y-m-d\TH:i.
        $mulai = old('starts_at', $showtime->exists ? $showtime->starts_at->format('Y-m-d\TH:i') : '');
        $selesai = old('ends_at', $showtime->exists ? $showtime->ends_at->format('Y-m-d\TH:i') : '');
        $statusTerpilih = old('status', $showtime->status ?? 'scheduled');
    @endphp

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>{{ $showtime->exists ? 'Ubah Jadwal Tayang' : 'Tambah Jadwal Tayang' }}</h3>
            <p class="text-muted-mf small mb-0">
                @if ($showtime->exists)
                    Perbarui waktu tayang
                    {{ $showtime->movie?->title ?? 'film ini' }} di {{ $showtime->studio?->name ?? 'studio ini' }}.
                @else
                    Pilih film, studio, dan rentang waktu tayang.
                @endif
            </p>
        </div>
        <div>
            <a href="{{ route('admin.showtimes.index') }}" class="btn-outline-mf">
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

    {{-- ================= FORM JADWAL ================= --}}
    <form method="POST" action="{{ $aksi }}">
        @csrf
        @if ($showtime->exists)
            @method('PUT')
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="mf-card">
                    <h5 class="mb-3">Data Jadwal</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="movie_id">Film <span class="text-danger">*</span></label>
                            <select name="movie_id" id="movie_id" class="form-select" required>
                                <option value="">-- Pilih Film --</option>
                                @foreach ($movies as $movie)
                                    <option value="{{ $movie->id }}"
                                        @selected((string) old('movie_id', $showtime->movie_id) === (string) $movie->id)>
                                        {{ $movie->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('movie_id')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="studio_id">Studio <span class="text-danger">*</span></label>
                            <select name="studio_id" id="studio_id" class="form-select" required>
                                <option value="">-- Pilih Studio --</option>
                                @foreach ($studios as $studio)
                                    <option value="{{ $studio->id }}"
                                        @selected((string) old('studio_id', $showtime->studio_id) === (string) $studio->id)>
                                        {{ $studio->name }} ({{ $studio->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('studio_id')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="starts_at">Waktu Mulai <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="starts_at" id="starts_at" class="form-control"
                                value="{{ $mulai }}" required>
                            @error('starts_at')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="ends_at">Waktu Selesai <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="ends_at" id="ends_at" class="form-control"
                                value="{{ $selesai }}" required>
                            @error('ends_at')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="price">Harga Tiket <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" class="form-control" min="1000" max="1000000"
                                value="{{ old('price', $showtime->price) }}" required>
                            @error('price')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="scheduled" @selected($statusTerpilih === 'scheduled')>Terjadwal</option>
                                <option value="playing" @selected($statusTerpilih === 'playing')>Sedang Tayang</option>
                                <option value="finished" @selected($statusTerpilih === 'finished')>Selesai</option>
                                <option value="cancelled" @selected($statusTerpilih === 'cancelled')>Dibatalkan</option>
                            </select>
                            @error('status')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= TOMBOL SIMPAN ================= --}}
            <div class="col-12 col-lg-4">
                <div class="mf-card">
                    <h5 class="mb-3">Simpan</h5>
                    <p class="small text-muted-mf">
                        Pastikan waktu selesai lebih besar dari waktu mulai.
                    </p>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-red flex-fill">
                            <i class="bi bi-check-lg"></i> {{ $showtime->exists ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
                        </button>
                        <a href="{{ route('admin.showtimes.index') }}" class="btn-outline-mf">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection
