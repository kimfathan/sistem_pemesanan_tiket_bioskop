{{-- Footer halaman publik --}}
<footer class="footer-mf">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="brand-text mb-2">Multi<span>Flex</span></div>
                <p class="mb-0">
                    Sistem Pemesanan Tiket Bioskop.<br>
                    Proyek Tugas Akhir Pemrograman Web Lanjut - Framework Laravel.
                </p>
            </div>

            <div class="col-md-3">
                <h6>Menu</h6>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('movies.index') }}">Now Showing</a>
                <a href="{{ route('showtimes.index') }}">Jadwal Tayang</a>
                <a href="{{ route('promos.index') }}">Promo</a>
            </div>

            <div class="col-md-3">
                <h6>Bantuan</h6>
                <a href="{{ route('contact') }}">Kontak</a>
                <a href="{{ route('booking.my') }}">Tiket Saya</a>
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            </div>

            <div class="col-md-2">
                <h6>Ikuti Kami</h6>
                <a href="#"><i class="bi bi-instagram"></i> Instagram</a>
                <a href="#"><i class="bi bi-facebook"></i> Facebook</a>
                <a href="#"><i class="bi bi-twitter-x"></i> Twitter</a>
            </div>
        </div>

        <hr class="my-4" style="border-color: var(--mf-border);">

        <div class="text-center small">
            &copy; {{ date('Y') }} MultiFlex Bioskop. Dibuat untuk keperluan tugas kuliah.
        </div>
    </div>
</footer>
