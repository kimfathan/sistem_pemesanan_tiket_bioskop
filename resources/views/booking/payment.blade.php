@extends('layouts.app')

@section('title', 'Pembayaran - ' . config('app.name'))

@section('content')

<div class="container py-5">

    {{-- Judul halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h1 class="section-title mb-1">Pembayaran</h1>
            <p class="text-muted-mf mb-0 small">
                Selesaikan pembayaran untuk transaksi <strong>{{ $booking->booking_code }}</strong>.
            </p>
        </div>
        <a href="{{ route('booking.detail', $booking) }}" class="btn-outline-mf">
            <i class="bi bi-arrow-left"></i> Kembali ke Detail
        </a>
    </div>

    {{-- Pesan flash (sukses / error) --}}
    <x-alert />

    {{-- Daftar error validasi --}}
    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-triangle"></i> Periksa kembali isian Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- ============ KOLOM KIRI: RINGKASAN TRANSAKSI ============ --}}
        <div class="col-lg-5">

            <div class="mf-card h-100">

                <h2 class="section-title" style="font-size:20px;">Ringkasan <span>Transaksi</span></h2>

                {{-- Data film, jadwal, dan studio --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="fw-semibold">{{ $booking->showtime->movie->title }}</div>
                        <div class="small text-muted-mf">
                            <i class="bi bi-calendar-event"></i>
                            {{ $booking->showtime->starts_at->format('d M Y H:i') }} WIB
                        </div>
                        <div class="small text-muted-mf">
                            <i class="bi bi-building"></i>
                            {{ $booking->showtime->studio->name }}
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="section-label">Kode Booking</div>
                        <div class="fw-semibold">{{ $booking->booking_code }}</div>
                    </div>
                </div>

                {{-- Daftar kursi yang dipesan beserta harganya --}}
                <div class="section-label mb-2">Kursi</div>
                <div class="table-mf mb-3">
                    @foreach ($booking->bookingSeats as $bookingSeat)
                        <div class="d-flex justify-content-between align-items-center py-2"
                            style="border-bottom:1px solid var(--mf-border);">
                            <span class="small">
                                <i class="bi bi-chair"></i>
                                {{ $bookingSeat->seat->seat_code }}
                                <span class="text-muted-mf">({{ ucfirst($bookingSeat->seat->type ?? 'Regular') }})</span>
                            </span>
                            <span class="small">{{ 'Rp' . number_format($bookingSeat->price) }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Promo yang dipakai --}}
                @if ($booking->promo)
                    <div class="d-flex justify-content-between align-items-center py-2 mb-2"
                        style="border-bottom:1px solid var(--mf-border);">
                        <span class="small">
                            <i class="bi bi-tag"></i>
                            Promo <code class="badge-genre">{{ $booking->promo->code }}</code>
                            <span class="text-muted-mf d-block">{{ $booking->promo->name }}</span>
                        </span>
                        <span class="small text-success">
                            -{{ 'Rp' . number_format($booking->discount) }}
                        </span>
                    </div>
                @endif

                {{-- Rincian biaya --}}
                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--mf-border);">
                    <span class="small text-muted-mf">Subtotal</span>
                    <span class="small">{{ 'Rp' . number_format($booking->subtotal) }}</span>
                </div>

                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--mf-border);">
                    <span class="small text-muted-mf">Diskon</span>
                    <span class="small text-success">-{{ 'Rp' . number_format($booking->discount) }}</span>
                </div>

                <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--mf-border);">
                    <span class="small text-muted-mf">Biaya layanan</span>
                    <span class="small">{{ 'Rp' . number_format($booking->service_fee) }}</span>
                </div>

                {{-- Total akhir --}}
                <div class="d-flex justify-content-between align-items-center py-3">
                    <span class="fw-semibold">Total</span>
                    <span class="price-tag" style="font-size:20px;">
                        {{ 'Rp' . number_format($booking->total) }}
                    </span>
                </div>

            </div>
        </div>

        {{-- ============ KOLOM KANAN: FORM PEMBAYARAN ============ --}}
        <div class="col-lg-7">

            <div class="mf-card">

                <h2 class="section-title" style="font-size:20px;">Form <span>Pembayaran</span></h2>

                <form action="{{ route('booking.payment.process', $booking) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Metode pembayaran --}}
                    <div class="mb-3">
                        <label for="payment_method">Metode Pembayaran</label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="">-- Pilih metode pembayaran --</option>
                            <option value="qris" {{ old('payment_method') == 'qris' ? 'selected' : '' }}>
                                QRIS
                            </option>
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                                Transfer Bank
                            </option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                Bayar Tunai di Kasir
                            </option>
                        </select>
                    </div>

                    {{-- Nomor referensi pembayaran (opsional) --}}
                    <div class="mb-3">
                        <label for="reference">Nomor Referensi <span class="text-muted-mf">(opsional)</span></label>
                        <input type="text" class="form-control" id="reference" name="reference"
                            value="{{ old('reference') }}" maxlength="60"
                            placeholder="Contoh: TRX-20240101-123456">
                    </div>

                    {{-- Unggah bukti pembayaran (opsional) --}}
                    <div class="mb-3">
                        <label for="proof">Bukti Pembayaran <span class="text-muted-mf">(opsional)</span></label>
                        <input type="file" class="form-control" id="proof" name="proof"
                            accept="image/jpeg,image/png,application/pdf">
                        <div class="form-text">
                            Format JPG, PNG, atau PDF &mdash; maksimal 2MB.
                        </div>
                    </div>

                    {{-- Catatan untuk kasir (opsional) --}}
                    <div class="mb-3">
                        <label for="note">Catatan <span class="text-muted-mf">(opsional)</span></label>
                        <textarea class="form-control" id="note" name="note" rows="3"
                            placeholder="Contoh: Pembayaran dilakukan atas nama Budi">{{ old('note') }}</textarea>
                    </div>

                    {{-- Tombol kirim bukti pembayaran --}}
                    <button type="submit" class="btn-red w-100">
                        <i class="bi bi-upload"></i> Kirim Bukti Pembayaran
                    </button>
                </form>

                {{-- Info verifikasi oleh kasir --}}
                <div class="mt-4 p-3" style="background:var(--mf-surface-2); border-radius:12px;">
                    <div class="fw-semibold small mb-1">
                        <i class="bi bi-info-circle"></i> Informasi Verifikasi
                    </div>
                    <p class="small text-muted-mf mb-0">
                        Pembayaran Anda akan <strong>diverifikasi oleh kasir</strong> sebelum tiket diterbitkan.
                        Setelah bukti dikirim, transaksi berstatus <em>Menunggu Verifikasi</em> dan e-ticket
                        akan otomatis tersedia pada halaman Tiket Saya. Jika verifikasi memerlukan waktu,
                        Anda dapat mengecek statusnya kapan saja.
                    </p>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection
