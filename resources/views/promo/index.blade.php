@extends('layouts.app')

@section('title', 'Promo - ' . config('app.name'))

@section('content')

    {{-- ================= JUDUL HALAMAN & BREADCRUMB ================= --}}
    <section class="py-4">
        <div class="container">

            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb small mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Promo</li>
                </ol>
            </nav>

            <h1 class="section-title">Promo <span>Terkini</span></h1>
            <p class="text-muted-mf mb-0">
                Gunakan kode promo yang masih berlaku untuk mendapatkan potongan harga tiket.
                Klik "Salin Kode" lalu tempelkan saatCheckout.
            </p>

        </div>
    </section>

    {{-- ================= NOTIFIKASI ================= --}}
    <div class="container">
        <x-alert />
    </div>

    {{-- ================= DAFTAR PROMO ================= --}}
    <section class="pb-5">
        <div class="container">

            <div class="row g-4">
                @forelse ($promos as $promo)
                    <div class="col-md-6 col-lg-4">
                        <div class="mf-card h-100 d-flex flex-column">

                            {{-- Nama promo dan nilai diskon --}}
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h3 class="fw-semibold text-white mb-0" style="font-size: 16px;">{{ $promo->name }}</h3>
                                <div class="price-tag">
                                    {{ $promo->discount_percent > 0 ? $promo->discount_percent . '%' : 'Rp' . number_format($promo->max_discount) }}
                                </div>
                            </div>

                            <p class="small text-muted-mf mb-3">{{ $promo->description }}</p>

                            {{-- Syarat promo --}}
                            <ul class="small text-muted-mf list-unstyled mb-3">
                                <li class="mb-1">
                                    <i class="bi bi-cart"></i>
                                    Minimal belanja {{ 'Rp' . number_format($promo->min_total) }}
                                </li>
                                @if ($promo->max_discount > 0)
                                    <li class="mb-1">
                                        <i class="bi bi-arrow-down-up"></i>
                                        Maksimal potongan {{ 'Rp' . number_format($promo->max_discount) }}
                                    </li>
                                @endif
                                <li class="mb-1">
                                    <i class="bi bi-ticket-perforated"></i>
                                    Kuota:
                                    {{ $promo->quota > 0 ? $promo->quota . ' ("' . $promo->used_count . ' terpakai")' : 'Tidak dibatasi' }}
                                </li>
                                <li>
                                    <i class="bi bi-calendar-range"></i>
                                    Berlaku {{ $promo->starts_at->format('d M Y') }} s/d {{ $promo->ends_at->format('d M Y') }}
                                </li>
                            </ul>

                            {{-- Kode promo dan tombol salin --}}
                            <div class="mt-auto d-flex gap-2 align-items-center">
                                <code class="badge-genre mb-0">{{ $promo->code }}</code>

                                <button type="button" class="btn-outline-mf btn-sm ms-auto"
                                    data-code="{{ $promo->code }}"
                                    onclick="navigator.clipboard.writeText(this.dataset.code).then(() => { const t = this.innerText; this.innerText = 'Tersalin!'; setTimeout(() => { this.innerText = t; }, 1500); });">
                                    <i class="bi bi-clipboard"></i> Salin Kode
                                </button>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <x-empty-state icon="bi-percent"
                            title="Belum ada promo"
                            message="Belum ada promo aktif saat ini. Silakan cek kembali beberapa hari lagi." />
                    </div>
                @endforelse
            </div>

        </div>
    </section>

@endsection
