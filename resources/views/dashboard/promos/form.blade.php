@extends('layouts.admin')

@section('title', $promo->exists ? 'Ubah Promo' : 'Tambah Promo')

@section('content')

    @php
        // Memastikan variabel galat validasi selalu tersedia.
        $errors ??= new \Illuminate\Support\ViewErrorBag;

        // Satu form dipakai untuk tambah dan ubah promo.
        $aksi = $promo->exists ? route('admin.promos.update', $promo) : route('admin.promos.store');
    @endphp

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>{{ $promo->exists ? 'Ubah Promo' : 'Tambah Promo' }}</h3>
            <p class="text-muted-mf small mb-0">
                @if ($promo->exists)
                    Perbarui promo <span class="fw-semibold">{{ $promo->code }}</span>.
                @else
                    Buat kode diskon baru untuk pemesan.
                @endif
            </p>
        </div>
        <div>
            <a href="{{ route('admin.promos.index') }}" class="btn-outline-mf">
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

    {{-- ================= FORM PROMO ================= --}}
    <form method="POST" action="{{ $aksi }}">
        @csrf
        @if ($promo->exists)
            @method('PUT')
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="mf-card">
                    <h5 class="mb-3">Data Promo</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="code">Kode Promo <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="code" class="form-control" value="{{ old('code', $promo->code) }}"
                                placeholder="Contoh: GAJAR25" maxlength="30" required>
                            <div class="small text-muted-mf mt-1">Otomatis disimpan dalam huruf besar.</div>
                            @error('code')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="name">Nama Promo <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $promo->name) }}"
                                placeholder="Contoh: Diskon Gawai" required>
                            @error('name')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="description">Deskripsi</label>
                            <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $promo->description) }}</textarea>
                            @error('description')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="discount_percent">Diskon (%) <span class="text-danger">*</span></label>
                            <input type="number" name="discount_percent" id="discount_percent" class="form-control" min="1"
                                max="100" value="{{ old('discount_percent', $promo->discount_percent) }}" required>
                            @error('discount_percent')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="max_discount">Maks. Potongan</label>
                            <input type="number" name="max_discount" id="max_discount" class="form-control" min="0"
                                value="{{ old('max_discount', $promo->max_discount) }}">
                            <div class="small text-muted-mf mt-1">Isi 0 jika tanpa batas maksimum.</div>
                            @error('max_discount')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="min_total">Minimum Belanja <span class="text-danger">*</span></label>
                            <input type="number" name="min_total" id="min_total" class="form-control" min="0"
                                value="{{ old('min_total', $promo->min_total) }}" required>
                            @error('min_total')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="quota">Kuota Promo <span class="text-danger">*</span></label>
                            <input type="number" name="quota" id="quota" class="form-control" min="0"
                                value="{{ old('quota', $promo->quota) }}" required>
                            <div class="small text-muted-mf mt-1">Isi 0 untuk kuota tanpa batas.</div>
                            @error('quota')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="starts_at">Mulai Berlaku <span class="text-danger">*</span></label>
                            <input type="date" name="starts_at" id="starts_at" class="form-control"
                                value="{{ old('starts_at', $promo->starts_at?->format('Y-m-d')) }}" required>
                            @error('starts_at')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="ends_at">Berakhir <span class="text-danger">*</span></label>
                            <input type="date" name="ends_at" id="ends_at" class="form-control"
                                value="{{ old('ends_at', $promo->ends_at?->format('Y-m-d')) }}" required>
                            @error('ends_at')
                                <div class="small text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                    @checked(old('is_active', $promo->is_active ?? true))>
                                <label class="form-check-label" for="is_active">Promo Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="mf-card">
                    <h5 class="mb-3">Simpan</h5>
                    <p class="small text-muted-mf">
                        Promo baru otomatis aktif dan bisa langsung dipakai pemesan selama periode berlakunya.
                    </p>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-red flex-fill">
                            <i class="bi bi-check-lg"></i> {{ $promo->exists ? 'Simpan Perubahan' : 'Simpan Promo' }}
                        </button>
                        <a href="{{ route('admin.promos.index') }}" class="btn-outline-mf">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection
