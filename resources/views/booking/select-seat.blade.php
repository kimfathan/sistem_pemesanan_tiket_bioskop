@extends('layouts.app')

@section('title', 'Pilih Kursi - ' . $showtime->movie->title)

@section('content')

    <div class="container py-4">

        {{-- ================= INFORMASI FILM & JADWAL ================= --}}
        <div class="mf-card mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-3">
                    <img src="{{ $showtime->movie->posterUrl() }}" alt="{{ $showtime->movie->title }}"
                        class="rounded" style="width:100%;max-height:180px;object-fit:cover;">
                </div>
                <div class="col-md-9">
                    <h4 class="fw-bold mb-1">{{ $showtime->movie->title }}</h4>

                    <div class="mb-2">
                        @foreach ($showtime->movie->genres as $genre)
                            <span class="badge-genre">{{ $genre->name }}</span>
                        @endforeach
                    </div>

                    <div class="small text-muted-mf">
                        <i class="bi bi-calendar-event"></i>
                        {{ $showtime->starts_at->format('l, d F Y') }} &mdash;
                        {{ $showtime->starts_at->format('H:i') }} WIB
                        &nbsp;|&nbsp;
                        <i class="bi bi-geo-alt"></i> {{ $showtime->studio->name }}
                        &nbsp;|&nbsp;
                        <i class="bi bi-clock"></i> {{ $showtime->movie->duration_minutes }} menit
                    </div>

                    <div class="price-tag mt-2">
                        {{ 'Rp' . number_format($showtime->price) }}
                        <span class="small text-muted-mf">/ kursi</span>
                    </div>
                </div>
            </div>
        </div>

        <x-alert />

        {{-- ================= FORM PEMESANAN ================= --}}
        <form method="POST" action="{{ route('booking.store') }}" id="formBooking">
            @csrf

            <input type="hidden" name="showtime_id" value="{{ $showtime->id }}">

            <div class="row g-4">

                {{-- ---------- Kolom kiri: denah kursi ---------- --}}
                <div class="col-lg-8">
                    <div class="seat-map">

                        <div class="screen">Layar Bioskop</div>

                        @php
                            // Kelompokkan kursi berdasarkan baris (A, B, C, ...) supaya rapi.
                            $seatsPerRow = $seats->groupBy('row_label');
                        @endphp

                        @foreach ($seatsPerRow as $rowLabel => $rowSeats)
                            <div class="seat-row">
                                <div class="me-2" style="width:26px;color:var(--mf-muted);font-size:12px;align-self:center;">
                                    {{ $rowLabel }}
                                </div>

                                @foreach ($rowSeats as $seat)
                                    @php
                                        // Hitung harga kursi ini: harga jadwal + tambahan sesuai tipe kursi.
                                        $seatPrice = $showtime->price + $seat->price_modifier;
                                        $isBooked = in_array($seat->id, $bookedIds);
                                    @endphp

                                    {{-- Checkbox disembunyikan, JS yang mengatur kelas "selected".
                                         Data harga disimpan di atribut data-price.
                                         Catatan: memakai <div> (bukan <label>) supaya klik
                                         tidak terjadi dua kali (label otomatis men-toggle input). --}}
                                    <div class="seat {{ $seat->type }} {{ $isBooked ? 'booked' : '' }}"
                                        data-seat-id="{{ $seat->id }}"
                                        data-seat-code="{{ $seat->seat_code }}"
                                        data-price="{{ $seatPrice }}"
                                        title="{{ $seat->seat_code }} - {{ 'Rp' . number_format($seatPrice) }}">

                                        <input type="checkbox" name="seats[]" value="{{ $seat->id }}"
                                            class="seat-checkbox" @disabled($isBooked)
                                            @checked(old('seats') && in_array($seat->id, old('seats')))>

                                        {{ $seat->number }}
                                    </div>
                                @endforeach
                            </div>
                        @endforeach

                        {{-- Keterangan warna kursi --}}
                        <div class="seat-legend">
                            <span><span class="dot" style="background:var(--mf-surface-2);border:1px solid var(--mf-border);"></span>
                                Regular (Rp0)</span>
                            <span><span class="dot" style="background:transparent;border:1px solid #4dabf7;"></span>
                                Premium (+Rp5.000)</span>
                            <span><span class="dot" style="background:transparent;border:1px solid #ffc107;"></span>
                                VIP (+Rp10.000)</span>
                            <span><span class="dot" style="background:var(--mf-red);"></span>
                                Terpilih</span>
                            <span><span class="dot" style="background:#3a3a46;"></span>
                                Sudah dibooking</span>
                        </div>
                    </div>
                </div>

                {{-- ---------- Kolom kanan: ringkasan pesanan ---------- --}}
                <div class="col-lg-4">
                    <div class="mf-card position-sticky" style="top:90px;">

                        <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>

                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted-mf">Jumlah kursi</span>
                            <strong id="jmlKursi">0 kursi</strong>
                        </div>

                        <div class="d-flex justify-content-between small mb-3">
                            <span class="text-muted-mf">Total harga</span>
                            <strong class="price-tag" id="totalHarga">Rp0</strong>
                        </div>

                        {{-- Daftar kursi yang dipilih (diisi oleh JS) --}}
                        <div id="daftarKursi" class="small text-muted-mf mb-3">
                            Belum ada kursi dipilih.
                        </div>

                        <hr style="border-color: var(--mf-border);">

                        {{-- Kode promo --}}
                        <div class="mb-3">
                            <label for="promo_code">Kode Promo (opsional)</label>
                            <input type="text" id="promo_code" name="promo_code" class="form-control"
                                value="{{ old('promo_code') }}" placeholder="Contoh: HEMAT10">
                        </div>

                        {{-- Catatan --}}
                        <div class="mb-3">
                            <label for="note">Catatan (opsional)</label>
                            <textarea id="note" name="note" class="form-control" rows="2"
                                placeholder="Contoh: mau di depan">{{ old('note') }}</textarea>
                        </div>

                        <button type="submit" class="btn-red w-100" id="btnLanjut">
                            <i class="bi bi-arrow-right"></i> Lanjut ke Pembayaran
                        </button>

                        <p class="small text-muted-mf mt-2 mb-0">
                            Maksimal 10 kursi per transaksi. Kursi yang sudah dibooking tidak bisa dipilih.
                            Metode pembayaran dipilih pada langkah berikutnya.
                        </p>
                    </div>
                </div>

            </div>
        </form>

    </div>

@endsection

@push('scripts')
    <script>
        // ============================================================
        //  Script halaman pilih kursi
        //  Fungsi: menangani klik kursi, menghitung total harga,
        //  dan menampilkan daftar kursi yang sudah dipilih.
        // ============================================================

        const MAX_KURSI = 10; // Batas maksimal kursi per transaksi

        // Ambil semua elemen kursi di denah.
        const seatLabels = document.querySelectorAll('.seat');
        const seatCheckboxes = document.querySelectorAll('.seat-checkbox');

        const elJumlah = document.getElementById('jmlKursi');
        const elTotal = document.getElementById('totalHarga');
        const elDaftar = document.getElementById('daftarKursi');

        /**
         * Format angka menjadi Rupiah, contoh: 84000 -> "Rp84.000"
         */
        function formatRupiah(angka) {
            return 'Rp' + angka.toLocaleString('id-ID');
        }

        /**
         * Hitung ulang ringkasan pesanan setiap kali kursi diklik.
         */
        function perbaruiRingkasan() {
            let jumlah = 0;
            let total = 0;
            let daftar = [];

            seatCheckboxes.forEach((checkbox) => {
                if (checkbox.checked) {
                    const label = checkbox.closest('.seat');
                    jumlah++;
                    total += parseInt(label.dataset.price);
                    daftar.push(label.dataset.seatCode);
                }
            });

            elJumlah.textContent = jumlah + ' kursi';
            elTotal.textContent = formatRupiah(total);

            if (daftar.length > 0) {
                elDaftar.innerHTML = '<span class="text-muted-mf">Kursi dipilih:</span> ' + daftar.join(', ');
            } else {
                elDaftar.textContent = 'Belum ada kursi dipilih.';
            }
        }

        // Event klik pada setiap kursi.
        seatLabels.forEach((label) => {
            label.addEventListener('click', function (event) {
                // Kursi yang sudah dibooking tidak boleh dipilih.
                if (this.classList.contains('booked')) {
                    event.preventDefault();
                    return;
                }

                const checkbox = this.querySelector('.seat-checkbox');

                // Kalau sudah 10 kursi dipilih, klik ini dibatalkan.
                if (!checkbox.checked && document.querySelectorAll('.seat-checkbox:checked').length >= MAX_KURSI) {
                    alert('Maksimal ' + MAX_KURSI + ' kursi dalam satu pemesanan.');
                    event.preventDefault();
                    return;
                }

                checkbox.checked = !checkbox.checked;
                this.classList.toggle('selected', checkbox.checked);

                perbaruiRingkasan();
            });
        });

        // Hitung ulang ringkasan saat halaman pertama dimuat (untuk data lama / validasi gagal).
        perbaruiRingkasan();
    </script>
@endpush
