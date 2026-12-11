@extends('layouts.app')

@section('title', 'Kontak - ' . config('app.name'))

@section('content')

    {{-- ================= JUDUL HALAMAN & BREADCRUMB ================= --}}
    <section class="py-4">
        <div class="container">

            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb small mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kontak</li>
                </ol>
            </nav>

            <h1 class="section-title">Hubungi <span>Kami</span></h1>
            <p class="text-muted-mf mb-0">
                Ada pertanyaan atau masukan tentang layanan MultiFlex? Tim kami siap membantu Anda.
            </p>

        </div>
    </section>

    {{-- ================= NOTIFIKASI ================= --}}
    <div class="container">
        <x-alert />
    </div>

    {{-- ================= INFORMASI KONTAK ================= --}}
    <section class="pb-4">
        <div class="container">
            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="mf-card h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-geo-alt text-white"></i>
                            <div class="section-label mb-0">Alamat</div>
                        </div>
                        <div class="small text-muted-mf">
                            Jl. Multiplex Raya No. 21<br>
                            Cibaduyut, Bandung 40135<br>
                            Jawa Barat, Indonesia
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="mf-card h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-telephone text-white"></i>
                            <div class="section-label mb-0">Telepon</div>
                        </div>
                        <div class="small text-muted-mf">
                            (022) 8765 4321<br>
                            WhatsApp: 0812 3456 7890<br>
                            <span class="text-warning">Layanan pelanggan</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="mf-card h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-envelope text-white"></i>
                            <div class="section-label mb-0">Email</div>
                        </div>
                        <div class="small text-muted-mf">
                            support@multiflex.test<br>
                            info@multiflex.test<br>
                            <span class="text-warning">Balasan maksimal 1x24 jam</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="mf-card h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-clock text-white"></i>
                            <div class="section-label mb-0">Jam Buka</div>
                        </div>
                        <div class="small text-muted-mf">
                            Senin - Jumat: 09.00 - 21.00<br>
                            Sabtu - Minggu: 10.00 - 22.00<br>
                            Hari libur: 11.00 - 20.00
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= FORM KONTAK (DEMO) & PETA ================= --}}
    <section class="pb-5">
        <div class="container">
            <div class="row g-4">

                {{-- Formulir kontak sederhana (demo, tidak dikirim ke server) --}}
                <div class="col-lg-7">
                    <div class="mf-card h-100">
                        <div class="section-label mb-3">Kirim Pesan</div>

                        <form onsubmit="return false;">
                            <div class="mb-3">
                                <label for="contact-name">Nama Lengkap</label>
                                <input type="text" id="contact-name" class="form-control" placeholder="Nama Anda">
                            </div>

                            <div class="mb-3">
                                <label for="contact-email">Email</label>
                                <input type="email" id="contact-email" class="form-control" placeholder="email@contoh.com">
                            </div>

                            <div class="mb-3">
                                <label for="contact-subject">Subjek</label>
                                <input type="text" id="contact-subject" class="form-control"
                                    placeholder="Contoh: Pertanyaan tentang promo">
                            </div>

                            <div class="mb-3">
                                <label for="contact-message">Pesan</label>
                                <textarea id="contact-message" class="form-control" rows="5"
                                    placeholder="Tuliskan pesan Anda di sini..."></textarea>
                            </div>

                            <button type="submit" class="btn-red" disabled>
                                <i class="bi bi-send"></i> Kirim
                            </button>

                            <div class="small text-muted-mf mt-2">
                                <i class="bi bi-info-circle"></i>
                                Formulir ini hanya tampilan demo dan belum dapat dikirim.
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Placeholder peta lokasi --}}
                <div class="col-lg-5">
                    <div class="mf-card h-100 d-flex flex-column">
                        <div class="section-label mb-3">Lokasi Bioskop</div>

                        <div class="rounded d-flex align-items-center justify-content-center text-center"
                            style="background: var(--mf-surface-2); border: 1px solid var(--mf-border); min-height: 240px; padding: 20px;">
                            <div>
                                <i class="bi bi-map" style="font-size: 40px; opacity: 0.4;"></i>
                                <div class="fw-semibold mt-2">Peta Lokasi</div>
                                <div class="small text-muted-mf">
                                    Jl. Multiplex Raya No. 21, Cibaduyut, Bandung<br>
                                    <span class="text-warning">Area peta demo</span>
                                </div>
                            </div>
                        </div>

                        <a href="#" class="btn-outline-mf w-100 mt-3">
                            <i class="bi bi-signpost-2"></i> Lihat di Peta
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
