# Naskah Penjelasan Program — MultiFlex Bioskop

> Aplikasi web pemesanan tiket bioskop berbasis Laravel 13 (PHP 8.4) dengan 3 peran pengguna:
> **Admin**, **Kasir**, dan **Penonton**.
>
> Dokumen ini menjelaskan program **dari sudut pandang cara kerja dan alurnya**, supaya mudah
> dipahami baik oleh pembuat program maupun orang yang hanya ingin memakainya.

---

## Daftar Isi

1. [Gambaran Besar Program](#1-gambaran-besar-program)
2. [Teknologi &alat yang Dipakai](#2-teknologi-alat-yang-dipakai)
3. [Struktur Folder Program](#3-struktur-folder-program)
4. [Cara Kerja Satu Permintaan (Request)](#4-cara-kerja-satu-permintaan-request)
5. [Peran Pengguna & Hak Akses](#5-peran-pengguna-hak-akses)
6. [Alur Pemesanan Tiket (Penonton)](#6-alur-pemesanan-tiket-penonton)
7. [Alur Kasir: Verifikasi Pembayaran & Check-in](#7-alur-kasir-verifikasi-pembayaran--check-in)
8. [Alur Admin: Manage Data](#8-alur-admin-manage-data)
9. [Perhitungan Harga, Promo, dan Kursi](#9-perhitungan-harga-promo-dan-kursi)
10. [Sistem Status Transaksi](#10-sistem-status-transaksi)
11. [Struktur Data (Tabel & Relasi)](#11-struktur-data-tabel--relasi)
12. [Keamanan](#12-keamanan)
13. [Fitur Laporan](#13-fitur-laporan)
14. [Sistem File (Upload)](#14-sistem-file-upload)
15. [Tampilan Halaman](#15-tampilan-halaman)
16. [Data Awal (Seeder)](#16-data-awal-seeder)
17. [Pengujian Otomatis](#17-pengujian-otomatis)
18. [Cara Menjalankan Program](#18-cara-menjalankan-program)
19. [Ringkasan Alur dalam Bentuk Diagram](#19-ringkasan-alur-dalam-bentuk-diagram)
20. [Catatan & Penjelasan Singkat Istilah](#20-catatan--penjelasan-singkat-istilah)

---

## 1. Gambaran Besar Program

Program ini adalah **sistem pemesanan tiket bioskop online** yang meniru cara kerja bioskop sungguhan:

- **Penonton** melihat film yang sedang tayang, memilih jadwal tayang, memilih kursi,
  memasukkan kode promo, lalu membayar dan mengunggah bukti transfer.
- **Kasir** memeriksa bukti pembayaran di dashboard. Kalau benar, transaksi di-approve dan
  **e-ticket terbit otomatis** (satu tiket untuk setiap kursi yang dipesan).
- **Penonton** tinggal datang ke bioskop, kode tiketnya di-check-in oleh petugas, tiket ditandai
  "sudah dipakai".
- **Admin** mengelola seluruh data master: film, jadwal tayang, studio & kursi, promo,
  dan pengguna. Admin juga bisa melihat laporan penjualan.

### Sifat penting dari program ini

| Sifat | Penjelasan |
|---|---|
| Berbasis database | Semua data (film, kursi, transaksi) disimpan di MySQL/SQLite, bukan di file statis |
| Otomatis | Harga, diskon, kode booking, kode tiket, dan e-ticket dihitung/dibuat otomatis oleh sistem |
| Berjenjang | Pembayaran tidak langsung "dibayar" — harus diverifikasi kasir dulu (status berjenjang) |
| Aman | Ada pembatasan akses berbasis peran + kepemilikan data (Policy) |
| Terstruktur | Logic bisnis dipisah ke Service, tidak dicampur di Controller |

---

## 2. Teknologi & Alat yang Dipakai

| Komponen | Versi / Keterangan | Fungsi |
|---|---|---|
| PHP | 8.3+ (dijalankan di 8.4) | Bahasa pemrograman utama |
| Laravel Framework | ^13.17 | Kerangka kerja (routing, ORM, keamanan, view) |
| Laravel Breeze | ^2.4 | Paket autentikasi: login, register, logout, lupa password |
| Laravel Tinker | ^3.0 | Terminal untuk bereksperimen dengan database |
| barryvdh/laravel-dompdf | ^3.1 | Membuat file PDF untuk unduh laporan |
| Laravel Pint | ^1.27 | Format kode otomatis (agar rapi & konsisten) |
| PHPUnit | ^12.5 | Menulis & menjalankan pengujian otomatis |
| Bootstrap 5.3.3 | via CDN | Tampilan halaman (navbar, tabel, tombol, form) |
| Bootstrap Icons | via CDN | Ikon di seluruh aplikasi |
| Alpine.js + Tailwind CSS | npm | tersedia untuk kebutuhan tampilan tambahan |
| Vite | ^8.0 | Tool bundling asset frontend |
| MySQL / SQLite | fleksibel | Database; default-nya SQLite supaya bisa langsung jalan |

> Catatan: tampilan memakai **Bootstrap 5** yang dimuat dari CDN, sehingga tidak perlu
> `npm run build` untuk melihat halaman. JavaScript khusus (misalnya denah kursi interaktif)
> ditulis langsung di dalam file Blade pada bagian `@push('scripts')`.

---

## 3. Struktur Folder Program

```
sistem_pemesanan_tiket_bioskop/
├── app/
│   ├── Http/
│   │   ├── Controllers/     ← pengatur alur per halaman
│   │   ├── Requests/        ← aturan validasi input form
│   │   └── Middleware/      ← penyaring akses berdasarkan role
│   ├── Models/              ← tabel database + relasi antar tabel
│   ├── Services/            ← logika bisnis (inti program)
│   ├── Policies/            ← aturan "siapa boleh akses data apa"
│   └── Providers/
├── bootstrap/app.php        ← konfigurasi aplikasi & daftar alias middleware
├── config/                  ← file konfigurasi (database, app, session, dll)
├── database/
│   ├── migrations/          ← blueprint pembuatan tabel
│   ├── seeders/             ← data contoh awal
│   └── factories/           ← pembuat data palsu untuk testing
├── resources/
│   ├── views/               ← file HTML (Blade) semua halaman
│   ├── css/ & js/           → asset frontend
├── routes/web.php           ← daftar semua URL
├── tests/                   ← pengujian otomatis
├── public/                  → entry point web + aset publik
└── Koreksi/                 → folder untuk dokumen & koreksi
```

### Penjelasan singkat tiap bagian

**`app/Models`** — satu file untuk satu tabel. Berisi nama kolom yang boleh diisi (`$fillable`),
pemindaian tipe data (`casts`), relasi antar tabel, dan method pembantu.

**`app/Http/Controllers`** — satu file untuk satu bagian halaman. Tugasnya: menerima request,
memanggil Service/Model, memilih halaman view, dan mengirim pesan sukses/error.

**`app/Http/Requests`** — tempat semua aturan validasi form. Dipanggil otomatis oleh Laravel
sebelum Controller berjalan, sehingga Controller tetap bersih.

**`app/Services`** — **tempat logika bisnis berada**. Contoh: menghitung total harga,
membuat transaksi secara aman, menerbitkan tiket, menghitung diskon.

**`app/Policies`** — aturan细 siapa boleh melihat/mengubah data tertentu.

**`app/Http/Middleware`** — pagar depan halaman, menyaring berdasarkan peran pengguna.

**`resources/views`** — seluruh tampilan HTML, memakai mesin template **Blade** milik Laravel.

---

## 4. Cara Kerja Satu Permintaan (Request)

Setiap kali pengguna membuka halaman atau mengirim form, urutannya **selalu sama**:

```
Browser (klik link / kirim form)
      │
      ▼
ROUTE (routes/web.php)            → URL dipetakan ke Controller + middleware
      │
      ▼
MIDDLEWARE (app/Http/Middleware)  → cek: sudah login? role-nya cocok?
      │
      ▼
FORM REQUEST (app/Http/Requests)  → validasi input (sebelum masuk Controller)
      │
      ▼
CONTROLLER (app/Http/Controllers) → ambil data, panggil Service, pilih View
      │
      ▼
SERVICE (app/Services)            → logika bisnis (hitung harga, transaksi, diskon)
      │
      ▼
MODEL (app/Models)                → query database lewat Eloquent (relasi, with())
      │
      ▼
VIEW (resources/views)            → HTML yang dikirim ke browser
```

### Contoh nyata: penonton menekan tombol "Pesan Tiket"

1. `routes/web.php` memetakan URL `/booking/{showtime}/seats` ke `BookingController@selectSeat`.
2. Middleware `auth` memastikan penonton sudah login. Kalau belum, diarahkan ke halaman login.
3. `BookingController@selectSeat` mengambil data jadwal, film, studio, lalu daftar seluruh kursi
   beserta menandai kursi mana yang **sudah terisi**.
4. View `booking/select-seat.blade.php` menggambar denah kursi. JavaScript di halaman itu
   menghitung total harga secara langsung saat kursi diklik.
5. Setelah tombol "Lanjut" ditekan, form terkirim ke `BookingController@store`.
6. Controller memanggil `BookingService::createBooking()` — di sinulah seluruh proses dibungkus
   `DB::transaction()` supaya tidak ada data setengah jadi.
7. Kalau berhasil, penonton diarahkan ke halaman pembayaran.

### Prinsip pemisahan tanggung jawab

| Lapisan | Tanggung jawab | Contoh |
|---|---|---|
| Controller | Mengatur request & tampilan | `$booking = $this->bookingService->createBooking(...)` |
| Service | Logika bisnis | Menghitung `total = subtotal - diskon + biaya layanan` |
| Model | Struktur data & query | `$booking->bookingSeats()->delete()` |

Aturan bakunya: **Controller mengatur, Service bekerja.** Karena itu rumus harga tidak pernah
ditulis di dalam Controller — semuanya terkumpul di `BookingService` dan `PromoService`, sehingga
mudah dipakai ulang dan mudah diuji.

---

## 5. Peran Pengguna & Hak Akses

Program ini punya tiga peran. Role disimpan di kolom `role` pada tabel `users`
(nilai: `admin`, `kasir`, atau `penonton`). User yang mendaftar secara otomatis
mendapat role **penonton** (nilai default di database).

### Tabel hak akses

| Halaman / Fitur | Penonton | Kasir | Admin |
|---|:---:|:---:|:---:|
| Beranda, Daftar film, Detail film | ✅ | ✅ | ✅ |
| Jadwal tayang, Promo, Kontak | ✅ | ✅ | ✅ |
| Memesan tiket (pilih kursi → bayar) | ✅ | ✅ | ✅ |
| "Tiket Saya" + e-ticket | ✅ | ✅ | ✅ |
| Dashboard (`/admin`) | ❌ | ✅ | ✅ |
| Verifikasi pembayaran | ❌ | ✅ | ✅ |
| Check-in tiket | ❌ | ✅ | ✅ |
| Laporan (PDF/Excel) | ❌ | ✅ | ✅ |
| Kelola Film | ❌ | ❌ | ✅ |
| Kelola Jadwal Tayang | ❌ | ❌ | ✅ |
| Kelola Studio & Kursi | ❌ | ❌ | ✅ |
| Kelola Promo | ❌ | ❌ | ✅ |
| Kelola Pengguna | ❌ | ❌ | ✅ |
| Hapus transaksi | ❌ | ❌ | ✅ |

### Cara pembatasan bekerja

**Lapisan 1 — Middleware (pagar halaman).**
Di `bootstrap/app.php`, middleware `role` didaftarkan sebagai alias:

```php
$middleware->alias([
    'role' => EnsureUserHasRole::class,
]);
```

Lalu dipakai di `routes/web.php`:

```php
Route::middleware(['auth', 'role:admin,kasir'])
    ->prefix('admin')
    ->group(function () {
        // hanya admin & kasir yang boleh masuk area ini
    });
```

Kalau role tidak termasuk, jawabannya **403 Forbidden**. Kalau belum login, diarahkan ke
halaman login.

**Lapisan 2 — Policy (pagar data).**
Middleware menjaga *halaman*, tapi tidak bisa mencegah orang mengubah ID di URL.
Karena itu setiap model punya Policy, misalnya `BookingPolicy`:

```php
public function view(User $user, Booking $booking): bool
{
    return $user->isStaf() || $booking->user_id === $user->id;
}
```

Dipanggil di Controller dengan `$this->authorize('view', $booking);`. Tanpa ini,
penonton bisa mengetik `/booking/12` di address bar dan melihat transaksi orang lain.

---

## 6. Alur Pemesanan Tiket (Penonton)

```
    ┌──────────────────────────────────────────────────┐
    │  [Halaman Publik]                                │
    │  Beranda / Daftar Film / Jadwal Tayang           │
    └──────────────────────────────────────────────────┘
                              │
                              ▼
    ┌──────────────────────────────────────────────────┐
    │  Pilih Jadwal Tayang                             │
    └──────────────────────────────────────────────────┘
                              │
                              ▼
    ┌──────────────────────────────────────────────────┐
    │  HALAMAN PILIH KURSI                             │
    │  (maks. 10 kursi)                                │
    └──────────────────────────────────────────────────┘
                              │ + kode promo (opsional)
                              ▼
    ┌──────────────────────────────────────────────────┐
    │  RINGKASAN & KONFIRMASI                          │
    │  klik "Bayar Sekarang"                           │
    └──────────────────────────────────────────────────┘
                              │
                              ▼
    ┌──────────────────────────────────────────────────┐
    │  HALAMAN PEMBAYARAN                              │
    └──────────────────────────────────────────────────┘
                              │
                              ▼
    ┌──────────────────────────────────────────────────┐
    │  STATUS: PENDING                                 │
    │  ← menunggu verifikasi kasir                     │
    └──────────────────────────────────────────────────┘
                              │
                              ▼
    ┌──────────────────────────────────────────────────┐
    │  Kasir verifikasi di dashboard                   │
    │  → STATUS: PAID → E-TICKET TERBIT                │
    └──────────────────────────────────────────────────┘
                              │
                              ▼
    ┌──────────────────────────────────────────────────┐
    │  Datang ke bioskop, kode tiket di-input          │
    │  → STATUS: CONFIRMED                             │
    └──────────────────────────────────────────────────┘
```

### Tahap 1 — Memilih film & jadwal

- Halaman beranda menampilkan film yang sedang tayang (status `playing`), film unggulan
  sebagai banner, jadwal tayang terdekat, dan promo aktif.
- Di halaman **Jadwal**, pengguna memilih tanggal (tab) dan film. Jadwal yang sudah lewat
  atau berstatus `cancelled` tidak ditampilkan.
- Detail film (`/movies/{slug}`) memuat sinopsis, genre, durasi, harga, ulasan, dan daftar
  jadwal tayangnya.

### Tahap 2 — Memilih kursi

Halaman `/booking/{showtime}/seats` menampilkan denah kursi:

- Kursi dikelompokkan per baris (A, B, C, ...) dan diberi nomor.
- Warna kursi menandai tipe: **regular**, **premium**, **vip**.
- Kursi yang **sudah terisi** diberi warna abu-abu dan otomatis tidak bisa diklik.
- JavaScript di halaman menghitung jumlah kursi, total harga, dan daftar kode kursi yang
  dipilih secara langsung — tanpa perlu refresh.
- Maksimal **10 kursi** per transaksi (divalidasi di server juga, bukan hanya di browser).

Data yang dikirim ke server: `showtime_id`, daftar `seats[]`, `promo_code` (boleh kosong),
dan `note` (catatan, opsional).

### Tahap 3 — Konfirmasi & pembuatan transaksi

Server memvalidasi: jadwal harus ada, minimal 1 kursi, maksimal 10 kursi, semua id kursi valid.
Setelah itu `BookingService::createBooking()` bekerja (lihat detail di [Bagian 9](#9-perhitungan-harga-promo-dan-kursi)).

Hasilnya: transaksi baru dengan kode acak seperti **`BKG-8F3K2A`** dan status **pending**.
Penonton langsung diarahkan ke halaman pembayaran.

### Tahap 4 — Pembayaran

Halaman pembayaran menampilkan ringkasan lengkap: film, jadwal, studio, daftar kursi +
harga masing-masing, subtotal, diskon, biaya layanan, dan total akhir.

Penonton memilih metode pembayaran:

| Metode | Label di layar | Keterangan |
|---|---|---|
| `qris` | QRIS | Umumnya butuh unggah bukti/screenshot QRIS |
| `bank_transfer` | Transfer Bank | Wajib ada bukti transfer (rekening/nominal) |
| `cash` | Bayar Tunai | Dibayar langsung di loket (bukti boleh kosong) |

Form juga menerima **bukti pembayaran** berupa file gambar (JPG/PNG) atau PDF maksimal 2 MB,
beserta nomor referensi transaksi.

Setelah dikirim, sistem membuat baris di tabel `payments` berstatus `pending` dan **tetap**
menggunakan status transaksi `pending`. Ini penting: **pembayaran belum dianggap sah sampai
kasir memverifikasinya.**

### Tahap 5 — "Tiket Saya" & pembatalan

Halaman `/my-tickets` menampilkan seluruh riwayat transaksi beserta statusnya, jumlah tiket,
dan aksi yang tersedia:

- **Batalkan** — hanya bisa kalau status masih `pending` atau `paid`. Saat dibatalkan, kursi
  dilepas supaya bisa dibooking orang lain, dan tiket yang sudah terbit ditandai `void`.
- **Lihat Detail** — riwayat pembayaran (termasuk bukti transfer), rincian harga, dan daftar
  tiket.

### Detail pembatalan

`BookingService::cancelBooking()` membungkus proses ini dalam `DB::transaction()`:

1. Ubah status transaksi menjadi `cancelled` + isi `cancelled_at`.
2. Tambahkan alasan pembatalan ke kolom `note`.
3. Hapus seluruh baris `booking_seats` → kursi kembali kosong dan langsung bisa dipesan orang lain.
4. Ubah status tiket yang sudah terbit menjadi `void` (tidak berlaku lagi).

---

## 7. Alur Kasir: Verifikasi Pembayaran & Check-in

### 7.1 Verifikasi pembayaran

1. Kasir masuk ke `/admin/orders`. Halaman ini menampilkan daftar transaksi dengan:
   - filter rentang tanggal (dari–sampai),
   - filter status,
   - filter judul film,
   - pencarian,
   - tab jumlah per status (jumlah transaksi menunggu verifikasi, sudah dibayar, dll).
2. Kasir membuka detail transaksi, yang menampilkan data pemesan, rincian kursi, total,
   dan **file bukti pembayaran** yang diunggah penonton (jika ada).
3. Kalau bukti sesuai, kasir menekan tombol **"Verifikasi Pembayaran"**.
4. `BookingService::verifyPayment()` menjalankan (di dalam satu transaksi database):
   - status transaksi `pending` → **`paid`**, isi `paid_at`;
   - payment terakhir ditandai `success` (kalau belum ada payment, sistem membuat otomatis
     dengan metode `cash` — untuk transaksi yang dibayar langsung di loket);
   - **satu e-ticket diterbitkan untuk setiap kursi**, dengan kode acak seperti **`TKT-9K2M4P`**.
5. Kalau transaksi sudah diverifikasi sebelumnya, sistem menolak dengan pesan
   "Transaksi ini sudah diverifikasi sebelumnya."

### 7.2 Check-in tiket di studio

1. Kasir membuka `/admin/tickets`. Ada kotak pencarian yang bisa mencari berdasarkan
   **kode tiket**, **kode kursi**, atau **kode booking**.
2. Kasir memasukkan kode tiket yang dibawa penonton, lalu menekan tombol check-in.
3. `BookingService::useTicket()`:
   - menolak kalau tiket sudah dipakai (`status` bukan `issued`);
   - mengubah status tiket menjadi **`used`**;
   - **jika semua tiket dalam satu transaksi sudah dipakai**, status transaksinya otomatis
     diubah menjadi **`confirmed`** dan `confirmed_at` diisi.
4. Tiket yang dipakai akan ditolak check-in kedua kali, dan transaksi `confirmed` tidak bisa
   dibatalkan lagi.

### 7.3 Pembatalan oleh kasir

Kasir juga bisa membatalkan transaksi (dengan alasan opsional) melalui halaman detail order.
Alurnya sama persis dengan pembatalan oleh penonton, dan kursinya langsung dilepas.

### 7.4 Penghapusan transaksi

Hanya **admin** yang bisa menghapus transaksi, dan penghapusan memakai *soft delete* —
artinya data tidak benar-benar hilang dari database, hanya disembunyikan dari daftar.
Tujuannya supaya data transaksi tidak hilang untuk keperluan audit.

---

## 8. Alur Admin: Manage Data

Admin masuk ke `/admin` (setelah login, `/dashboard` otomatis mengarahkan staf ke
`admin.dashboard`, sedangkan penonton kembali ke halaman depan).

### 8.1 Dashboard

Isi dashboard menyesuaikan dengan peran:

- **Admin** melihat: total transaksi, transaksi menunggu verifikasi, transaksi terbayar,
  pendapatan, transaksi hari ini, 5 transaksi terbaru, 5 film terlaris, jadwal tayang hari ini,
  **ditambah** jumlah user, jumlah film, jumlah tiket, dan jumlah pembayaran.
- **Kasir** melihat statistik yang sama kecuali bagian khusus admin (dipilih lewat
  `if ($user->isAdmin())`).

### 8.2 Kelola Film

- **Tambah**: judul, sinopsis, sutradara, pemeran, durasi (30–400 menit), rating (0–10),
  tanggal rilis, harga dasar tiket (Rp1.000–Rp1.000.000), status (`draft`/`playing`/`archived`),
  penanda "unggulan" (untuk banner halaman depan), trailer URL, poster (gambar maks. 2 MB),
  dan minimal satu genre.
- **Slug dibuat otomatis** dari judul, misalnya `Dune: Part Two` → `dune-part-two`.
- Poster diunggah ke Laravel Storage (disk `public`, folder `posters`). Kalau poster diganti,
  file lama otomatis dihapus supaya tidak menumpuk.
- Relasi genre (banyak-ke-banyak) disimpan lewat `$movie->genres()->sync(...)`.
- **Hapus** memakai *soft delete*. Film yang dihapus masih bisa dipulihkan lewat tombol
  "Pulihkan" (`POST /admin/movies/{id}/restore`).

### 8.3 Kelola Jadwal Tayang

Admin menentukan: film mana, studio mana, jam mulai, jam selesai (harus setelah mulai),
harga tiket per kursi untuk jadwal tersebut, dan status jadwal
(`scheduled`/`playing`/`finished`/`cancelled`).

Penting: **harga disimpan di tabel `showtimes`, bukan di film.** Artinya satu film bisa
tayang dengan harga berbeda di jam atau studio yang berbeda.

### 8.4 Kelola Studio & Kursi

Admin cukup mengisi: nama studio, kode studio (mis. `S1`), jumlah baris (1–20), dan jumlah
kursi per baris (1–30).

Kursi **dibuat otomatis** oleh `StudioService::createStudio()`:

```
Baris:   A    B    C    D    E    F
         1 2 3 4 5 6 7 8  ← 8 kursi per baris
Kursi:  A1 A2 ... A8, B1 B2 ... B8, ... F8
Kode:    S1A1, S1A2, ... S1F8   (kode studio + baris + nomor)
```

Tipe & tambahan harga kursi ditentukan otomatis:

| Tipe | Baris | Tambahan Harga |
|---|---|---|
| `vip` | Baris paling belakang | +Rp10.000 |
| `premium` | Dua baris terakhir (kecuali baris VIP) | +Rp5.000 |
| `regular` | Sisanya | +Rp0 |

Seluruh pembuatan studio + kursi dibungkus satu transaksi database, jadi tidak mungkin ada
studio tanpa kursi.

### 8.5 Kelola Promo

Admin mengisi: kode promo (maks. 30 karakter, otomatis jadi huruf kapital), nama, deskripsi,
diskon persen (1–100%), batas maksimum potongan ( rupiah), minimal belanja, kuota pemakaian
(0 = tak terbatas), tanggal mulai & berakhir (berakhir tidak boleh sebelum mulai), dan
status aktif.

### 8.6 Kelola Pengguna

Admin dapat menambah, mengubah, dan menghapus user. Password di-*hash* otomatis oleh Laravel
(lewat `casts()` pada model `User`), dan password kosong saat edit berarti "biarkan password
lama". Admin tidak bisa menghapus akunnya sendiri — sistem menolak dengan pesan error.

---

## 9. Perhitungan Harga, Promo, dan Kursi

### 9.1 Harga sebuah kursi

```
Harga satu kursi = Harga jadwal tayang + Tambahan sesuai tipe kursi
```

Contoh: film "Interstellar" (harga dasar Rp45.000) tayang di jadwal Rp45.000.
Penonton memilih kursi VIP → `45.000 + 10.000 = Rp55.000`.

### 9.2 Rumus total transaksi

```
Subtotal      = jumlah (harga jadwal + tambahan tipe kursi)
Diskon        = hasil hitung promo (bila kode promo valid & memenuhi syarat)
Biaya Layanan = Rp3.000 (tetap, per transaksi)
Total         = Subtotal − Diskon + Biaya Layanan
```

Biaya layanan nilainya konstan di `BookingService::SERVICE_FEE`.

### 9.3 Syarat promo agar berlaku

Promo **hanya dipakai** kalau semua ini terpenuhi:

1. Kodenya diketik user dan ditemukan di database (pencarian tidak membedakan huruf
   besar/kecil).
2. `is_active` = aktif.
3. Tanggal hari ini berada di antara `starts_at` dan `ends_at`.
4. Kuota belum habis (`quota` = 0 berarti tak terbatas).
5. Total belanja ≥ `min_total` (minimal belanja).

### 9.4 Cara menghitung diskon

```
potongan = total x (diskon persen ÷ 100)
```

- Bila `max_discount` > 0 dan potongan melebihi batas itu, potongan dipotong tepat di batas.
- Bila total belanja di bawah `min_total`, diskon = 0.
- Potongan tidak mungkin melebihi total belanja.

### 9.5 Contoh promo bawaan

| Kode | Nama | Diskon | Batas Potongan | Min. Belanja | Kuota |
|---|---|---|---|---|---|
| `HEMAT10` | Diskon 10% | 10% | Rp20.000 | Rp50.000 | 100 |
| `NEWUSER` | Promo User Baru | Rp15.000 | Rp15.000 | Rp40.000 | 50 |
| `WEEKEND20` | Diskon Akhir Pekan 20% | 20% | Rp50.000 | Rp100.000 | 30 |
| `LAMA` | Promo Kadaluarsa (contoh) | 15% | Rp10.000 | Rp30.000 | 10 (habis) |

Setiap kali promo dipakai, penghitung `used_count` bertambah satu — otomatis, di dalam transaksi
yang sama dengan pembuatan booking.

### 9.6 Catatan Penting: Mencegah Kursi Terjual Ganda

Ini bagian paling menarik dari program. Bayangkan dua orang memesan kursi A1 pada jam 21.00
pada detik yang sama. Bagaimana mencegahnya?

`BookingService::createBooking()` melakukan tiga hal berurutan:

1. **Kunci baris kursi** dengan `lockForUpdate()`. Bayangkan kursi A1 dikunci seperti pagar
   sementara: orang kedua harus menunggu sampai transaksi pertama selesai. Efeknya, kedua
   orang tidak bisa memproses kursi yang sama secara bersamaan.
2. **Cek ulang ketersediaan** — apakah kursi itu sudah terisi di `booking_seats` untuk jadwal
   tersebut? Kalau sudah, lempar error:
   *"Kursi A1 sudah dibooking oleh orang lain. Silakan pilih kursi lain."*
3. **Terapkan aturan database** — tabel `booking_seats` punya index unik
   `UNIQUE(showtime_id, seat_id)`. Artinya database sendiri akan menolak kalau ada dua transaksi
   dengan kursi yang sama pada jadwal yang sama. Jadi meski semua Checking gagal, lapis
   database tetapActs sebagai pengaman terakhir.

Semua langkah di atas dibungkus `DB::transaction()`. Kalau ada error di tengah (misalnya
diskon gagal dihitung), **semua perubahan dibatalkan** dan tidak ada transaksi setengah jadi.

---

## 10. Sistem Status Transaksi

Status transaksi disimpan di kolom `status` (tipe `enum` pada tabel `bookings`).

```
PENDING  ──(kasir verifikasi pembayaran)──►  PAID
PENDING  ──(pembatalan penonton / kasir)────►  CANCELLED
PENDING  ──(tidak dibayar sampai batas waktu)►  EXPIRED
PAID     ──(dana dikembalikan ke penonton)──►  REFUNDED
PAID     ──(semua tiket sudah di-check-in)─►  CONFIRMED

Keterangan:
  PENDING    = transaksi dibuat, menunggu verifikasi kasir.
  PAID       = kasir sudah memverifikasi, e-ticket terbit.
  CONFIRMED  = tiket dipakai di studio.
  CANCELLED  = dibatalkan, kursi dilepas dan tiket jadi void.
  EXPIRED    = lewat batas waktu tanpa pembayaran.
  REFUNDED   = pesanan dibatalkan setelah pembayaran.
```

| Status | Arti | Siapa yang Mengubah | Warna Badge |
|---|---|---|---|
| `pending` | Menunggu verifikasi kasir | Sistem (saat penonton memesan) | Kuning (warning) |
| `paid` | Sudah dibayar, tiket terbit | Kasir / Admin | Hijau (success) |
| `confirmed` | Tiket sudah dipakai (check-in) | Kasir / Admin | Biru (primary) |
| `cancelled` | Dibatalkan, kursi dilepas | Penonton (pemilik) / Kasir | Abu (secondary) |
| `expired` | Kadaluarsa, tidak dibayar | Admin | Abu (secondary) |
| `refunded` | Dananya dikembalikan | Admin | Hitam (dark) |

Setiap status punya **label bahasa Indonesia** dan **warna badge Bootstrap** yang dibuat
otomatis oleh method `statusLabel()` dan `statusColor()` di model `Booking`, sehingga tampilan
konsisten di semua tabel.

---

## 11. Struktur Data (Tabel & Relasi)

### Daftar tabel

| Tabel | Isi | Catatan Penting |
|---|---|---|
| `users` | Akun pengguna | `role` (admin/kasir/penonton), `password` di-hash |
| `movies` | Data film | `slug` unik, `status`, `price`, *soft delete* |
| `genres` | Genre film | Relasi M2M ke `movies` lewat `genre_movie` |
| `genre_movie` | Tabel pivot genre ↔ film | Penghapus otomatis bila salah satu sisi dihapus |
| `studios` | Ruangan bioskop | Kode unik, jumlah baris & kursi |
| `seats` | Kursi fisik dalam studio | `seat_code` unik, `type`, `price_modifier` |
| `showtimes` | Jadwal tayang | `movie_id` + `studio_id` + jam + harga |
| `bookings` | Transaksi pemesanan | Kode unik, rincian harga, `status`, *soft delete* |
| `booking_seats` | Kursi yang dipesan per transaksi | **UNIQUE(showtime_id, seat_id)** |
| `payments` | Riwayat pembayaran | Satu transaksi bisa punya beberapa payment |
| `tickets` | E-ticket | Satu tiket per kursi, kode unik |
| `promos` | Kode diskon | Persen + batas + min. belanja + kuota + periode |
| `reviews` | Ulasan film | Rating 1–5 + komentar |

### Peta relasi

```
BOOKINGS       ──>  USERS
BOOKINGS       ──>  SHOWTIMES
BOOKINGS       ──>  PROMOS    (nullable)
BOOKING_SEATS  ──>  BOOKINGS
BOOKING_SEATS  ──>  SHOWTIMES
BOOKING_SEATS  ──>  SEATS
TICKETS        ──>  BOOKINGS
TICKETS        ──>  USERS
PAYMENTS       ──>  BOOKINGS
PAYMENTS       ──>  USERS
SEATS          ──>  STUDIOS
SHOWTIMES      ──>  MOVIES
SHOWTIMES      ──>  STUDIOS
REVIEWS        ──>  USERS
REVIEWS        ──>  MOVIES
GENRE_MOVIE    ──>  GENRES    (tabel pivot)
GENRE_MOVIE    ──>  MOVIES    (tabel pivot)

──>  berarti: tabel di KIRI punya foreign key yang menunjuk ke tabel di KANAN.
Hubungan Movie <-> Genre (banyak ke banyak) memakai tabel pivot genre_movie.
```

### Penjelasan tiap relasi

| Relasi | Jenis | Artinya |
|---|---|---|
| User → Booking | satu ke banyak | Satu orang bisa punya banyak transaksi |
| Movie → Showtime | satu ke banyak | Satu film tayang di banyak jadwal |
| Movie ↔ Genre | banyak ke banyak | Satu film bisa punya beberapa genre |
| Studio → Seat | satu ke banyak | Satu studio berisi banyak kursi |
| Showtime ↔ Seat | lewat `booking_seats` | Menandai kursi yang terisi pada jadwal tertentu |
| Booking → BookingSeat | satu ke banyak | Detail kursi dalam satu transaksi |
| Booking → Ticket | satu ke banyak | Satu tiket per kursi yang dipesan |
| Booking → Payment | satu ke banyak | Riwayat pembayaran (bisa coba beberapa metode) |
| Booking → Promo | banyak ke satu | Promo yang dipakai (opsional) |

### Normalisasi & denormalisasi

Tabel `tickets` sengaja **menyalin** sebagian data (`seat_code`, `movie_title`, `showtime_at`,
`price`) dari tabel aslinya. Ini disebut denormalisasi, dan tuannya: kalau nanti film atau jadwal
diubah admin, tiket yang sudah terbit **tidak ikut berubah** — tiket adalah bukti transaksi
historis, jadi isinya harus terkunci saat tiket terbit. Tabel `booking_seats` juga menyimpan
`price` terpisah, karena harga sebuah kursi bisa berbeda antar transaksi.

---

## 12. Keamanan

Lima lapis keamanan yang dipakai program ini:

### 12.1 Autentikasi (Laravel Breeze)

- Halaman **login**, **register**, **logout**, **lupa password**, dan **reset password**
  tersedia dan berfungsi penuh.
- Password disimpan dalam bentuk *hash* (bcrypt/argon), bukan teks biasa.
- Pengaturan "ingat saya" dan "verifikasi email" juga tersedia.

### 12.2 Hashing otomatis

Di model `User`:

```php
protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',   // Laravel hash otomatis saat di-assign
    ];
}
```

Artinya di mana pun_kita menulis `User::create(['password' => 'rahasia'])` atau
`$user->update(['password' => 'rahasia'])`, Laravel otomatis mengubahnya menjadi hash.
Tidak ada kode yang harus memanggil `Hash::make()` secara manual (kecuali di
`RegisteredUserController` bawaan Breeze).

### 12.3 CSRF Protection

Semua form yang mengubah data memakai `@csrf`. Tanpa itu, situs lain bisa menyuruh browser
pengunjung mengirim form palsu ke aplikasi ini.

### 12.4 Middleware per Role

Sudah dijelaskan di [Bagian 5](#5-peran-pengguna-hak-akses). Area `/admin` dilindungi
`role:admin,kasir`, dan sub-bagian admin dilindungi lagi oleh `role:admin`.

### 12.5 Policy (kepemilikan data)

Menjaga detail transaksi, e-ticket, dan master data hanya bisa diakses pihak yang berhak.
Contoh: penonton hanya bisa melihat transaksi miliknya sendiri; mengedit film hanya admin;
menghapus transaksi hanya admin.

### 12.6 Validasi Input

Semua input form divalidasi di `Form Request` dengan pesan error berbahasa Indonesia:

| Form | Aturan Penting |
|---|---|
| Booking | 1–10 kursi, `showtime_id` harus ada, tiap id kursi harus valid |
| Pembayaran | Metode harus `qris`/`bank_transfer`/`cash`, bukti maks 2 MB (JPG/PNG/PDF) |
| Film | Judul wajib, durasi 30–400 menit, rating 0–10, harga Rp1.000–Rp1.000.000, min. 1 genre |
| Promo | Diskon 1–100%, kode unik, tanggal berakhir ≥ tanggal mulai |
| Jadwal | Jam selesai harus setelah jam mulai |
| Studio | Kode unik, 1–20 baris, 1–30 kursi per baris |
| User | Role harus salah satu dari admin/kasir/penonton |

Selain validasi form, ada validasi **logika bisnis** di Service (misalnya "kursi sudah
dibooking", "transaksi sudah diverifikasi") yang pesannya dikembalikan ke layar sebagai flash
message.

---

## 13. Fitur Laporan

Halaman `/admin/reports` dikelola oleh `ReportService`.

### Filter

- Rentang tanggal (dari / sampai)
- Status transaksi
- Judul film

Filter yang sama berlaku untuk tampilan di layar maupun untuk file yang diunduh.

### Ringkasan angka

- Total transaksi
- Total tiket terjual (transaksi berstatus `paid` + `confirmed`)
- Total pendapatan
- Total diskon yang diberikan
- Jumlah transaksi menunggu verifikasi
- Jumlah transaksi dibatalkan/kedaluwarsa

Ditambah dua tabel rekap: **rekap per status** dan **rekap per film** (film paling laris),
diurutkan dari pendapatan terbesar.

### Unduh Laporan

| Format | Cara Kerja | Catatan |
|---|---|---|
| **PDF** | `barryvdh/laravel-dompdf` merender view `dashboard.reports.pdf` | Kertas A4 portrait, nama file `laporan-transaksi-YYYY-MM-DD.pdf` |
| **Excel (CSV)** | Data ditulis langsung ke `php://output` memakai `fputcsv()` | Diawali BOM UTF-8 supaya karakter Indonesia (mis. "Rp") terbaca benar di Excel; nama file `laporan-transaksi-YYYY-MM-DD.csv` |

Isi kolom CSV: Kode Booking, Tanggal, Pemesan, Film, Jadwal, Studio, Jumlah Kursi, Subtotal,
Diskon, Biaya Layanan, Total, Metode Bayar, Status.

---

## 14. Sistem File (Upload)

Ada dua jenis file yang diunggah:

| Jenis | Disimpan di | Dibatasi | Digunakan Untuk |
|---|---|---|---|
| Poster film | `storage/app/public/posters` | Gambar (JPG/PNG/WEBP), maks 2 MB | Cover film di halaman daftar & detail |
| Bukti pembayaran | `storage/app/public/payment-proofs` | JPG/PNG/PDF, maks 2 MB | Dilihat kasir saat verifikasi pembayaran |

Agar file bisa diakses lewat URL browser, jalankan sekali:

```bash
php artisan storage:link
```

Perintah ini membuat *symbolic link* dari `public/storage` ke `storage/app/public`.

Kalau poster diganti, file lamanya dihapus otomatis supaya tidak menumpuk di server.
Bukti pembayaran dihapus dari storage melalui `BookingService::deleteProof()`.

---

## 15. Tampilan Halaman

### Halaman Publik (tanpa login)

| URL | Isi |
|---|---|
| `/` | Beranda: banner film unggulan, film sedang tayang, jadwal terdekat, promo aktif |
| `/movies` | Daftar film dengan pencarian & filter genre |
| `/movies/{slug}` | Detail film: sinopsis, genre, harga, ulasan, jadwal tayang |
| `/schedule` | Jadwal tayang dengan tab per tanggal & filter film |
| `/promo` | Daftar promo yang sedang berlaku |
| `/contact` | Halaman kontak |

### Halaman Penonton (wajib login)

| URL | Isi |
|---|---|
| `/booking/{showtime}/seats` | Denah kursi interaktif |
| `/booking/{showtime}/payment` | Form pembayaran + unggah bukti |
| `/booking/{booking}` | Detail transaksi & status |
| `/booking/{booking}/cancel` | Pembatalan transaksi |
| `/my-tickets` | Riwayat transaksi & tiket |
| `/tickets/{ticket}` | E-ticket (dapat dicetak) |

### Halaman Admin/Kasir

| URL | Isi |
|---|---|
| `/admin` | Dashboard statistik |
| `/admin/orders` | Daftar transaksi + verifikasi |
| `/admin/orders/{booking}` | Detail transaksi + bukti bayar |
| `/admin/tickets` | Daftar tiket + check-in |
| `/admin/reports` | Laporan + unduh PDF/Excel |
| `/admin/movies`, `/admin/showtimes`, `/admin/studios`, `/admin/promos`, `/admin/users` | Manage master data (khusus admin) |

### Komponen Blade yang dipakai berulang

| Komponen | Fungsi |
|---|---|
| `components/alert.blade.php` | Menampilkan pesan sukses / error (flash message) |
| `components/empty-state.blade.php` | Tampilan "belum ada data" yang rapi |
| `components/movie-card.blade.php` | Kartu film yang dipakai di daftar film & beranda |
| `components/stat-card.blade.php` | Kartu statistik untuk dashboard |
| `layouts/app.blade.php` | Kerangka halaman publik |
| `layouts/admin.blade.php` | Kerangka halaman dashboard (ada menu samping) |
| `layouts/guest.blade.php` | Kerangka halaman login/register |

Tiga layout ini memakai `@include('layouts.partials.navbar')` dan `footer` sehingga navigasi
selalu konsisten.

---

## 16. Data Awal (Seeder)

`php artisan migrate --seed` mengisi database dengan data contoh yang realistis:

1. **Genre** — Action, Drama, Sci-Fi, Adventure, Animation, Comedy, Fantasy, Thriller, Horror
2. **User** — 1 admin, 2 kasir, 4 penonton
3. **Studio** — 3 studio: Studio 1 (S1, 48 kursi), Studio 2 (S2, 30 kursi), Studio 3 (S3, 24 kursi)
4. **Movie** — 10 film (Interstellar, Dune: Part Two, Avengers: Endgame, Inception, dll) lengkap
   dengan sinopsis, genre, dan harga
5. **Showtime** — jadwal untuk 7 hari ke depan pada jam 12:00, 15:00, 18:00, dan 21:00,
   studio dibagi bergantian, durasi + 30 menit jeda antarfilm
6. **Promo** — 4 kode promo (satu sengaja kedaluwarsa untuk uji tampilan)
7. **Review** — ulasan film dari beberapa penonton
8. **Booking** — contoh transaksi dengan berbagai status (pending, paid, confirmed, cancelled)
   supaya semua fitur langsung bisa dicoba

### Akun pengujian

Semua akun memakai password **`password`**:

| Peran | Email |
|---|---|
| Admin | `admin@bioskop.test` |
| Kasir | `kasir@bioskop.test`, `kasir2@bioskop.test` |
| Penonton | `penonton@bioskop.test`, `budi@bioskop.test`, `siti@bioskop.test`, `andi@bioskop.test` |

---

## 17. Pengujian Otomatis

Program ini dilengkapi pengujian otomatis (PHPUnit) yang memverifikasi perilaku penting:

| Berkas Pengujian | Yang Diuji |
|---|---|
| `tests/Feature/BookingFlowTest.php` | Alur pesan → verifikasi kasir → tiket terbit; kursi ganda; promo; pembatalan |
| `tests/Feature/AccessControlTest.php` | Middleware role & Policy (user tidak bisa mengakses data orang lain) |
| `tests/Feature/ReportTest.php` | Halaman laporan, filter, unduh PDF & Excel |
| `tests/Feature/ExampleTest.php` | Halaman publik terbuka tanpa error |
| `tests/Feature/Auth/*` | Login, register, lupa password, ubah password (dari Laravel Breeze) |
| `tests/Unit/ExampleTest.php` | Pengujian unit dasar |

Menjalankannya:

```bash
php artisan test
```

---

## 18. Cara Menjalankan Program

### Prasyarat

- PHP 8.3 atau lebih baru
- Composer
- Node.js (opsional, hanya untuk aset frontend)

### Langkah-langkah

```bash
# 1. Ambil dependensi PHP
composer install

# 2. Siapkan file .env dan kunci enkripsi
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# 3. Buat tabel database + isi data contoh
php artisan migrate --seed

# 4. (Opsional) aktifkan akses file upload
php artisan storage:link

# 5. Jalankan server
php artisan serve
```

Buka **http://localhost:8000**.

> **Catatan database:** secara default aplikasi memakai **SQLite**
> (`database/database.sqlite`) supaya bisa langsung dijalankan tanpa server database tambahan.
> Untuk memakai MySQL (MAMP), ubah `DB_CONNECTION=mysql` pada `.env` dan sesuaikan
> `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

### Perintah yang sering dipakai

| Perintah | Kegunaan |
|---|---|
| `php artisan serve` | Menjalankan server pengembangan di port 8000 |
| `php artisan migrate` | Menjalankan migration (membuat/mengubah tabel) |
| `php artisan migrate:fresh --seed` | Reset database + isi data contoh |
| `php artisan route:list` | Melihat semua URL beserta middleware-nya |
| `php artisan tinker` | Terminal untuk mencoba query Eloquent |
| `php artisan storage:link` | Menghubungkan `public/storage` ke `storage/app/public` |
| `php artisan test` | Menjalankan pengujian otomatis |
| `vendor/bin/pint` | Merapikan format kode otomatis |

---

## 19. Ringkasan Alur dalam Bentuk Diagram

### Alur pemesanan lengkap (dengan peran)

```
┌──────────────────────┐   ┌──────────────────────┐   ┌──────────────────────┐
│       PENONTON       │   │         KASIR        │   │         ADMIN        │
└──────────────────────┘   └──────────────────────┘   └──────────────────────┘
│ 1. Lihat film &      │   │ 1. Buka daftar order │   │ 1. Kelola film &     │
│     jadwal           │   │                      │   │     jadwal           │
│ ↓                    │   │ ↓                    │   │ ↓                    │
│ 2. Pilih kursi +     │   │ 2. Periksa bukti     │   │ 2. Kelola studio &   │
│     promo            │   │     bayar            │   │     kursi            │
│ ↓                    │   │ ↓                    │   │ ↓                    │
│ 3. Bayar + unggah    │   │ 3. Verifikasi → PAID │   │ 3. Kelola promo kode │
│     bukti            │   │                      │   │                      │
│ ↓                    │   │ ↓                    │   │ ↓                    │
│ 4. Transaksi PENDING │   │ 4. E-ticket terbit   │   │ 4. Kelola user & hak │
│                      │   │                      │   │     akses            │
│ ↓                    │   │ ↓                    │   │ ↓                    │
│ 5. Input kode tiket  │   │ 5. Input kode tiket  │   │ 5. Lihat laporan     │
│                      │   │                      │   │     okupansi         │
│ ↓                    │   │ ↓                    │   │ ↓                    │
│ 6. Tiket CONFIRMED   │   │ 6. Tiket jadi USED   │   │ 6. Proses refund     │
│                      │   │                      │   │     manual           │
│ ↓                    │   │ ↓                    │   │ ↓                    │
│ 7. Batal → CANCELLED │   │ 7. Lihat laporan     │   │ 7. Backup & pulihkan │
│                      │   │                      │   │     data             │
└──────────────────────┘   └──────────────────────┘   └──────────────────────┘
```

### Lapisan program yang dipanggil di setiap langkah

```
PENONTON               SISTEM / BACKEND      KASIR
─────────              ────────────────      ─────

klik "Pesan"      →    Route + Middleware auth
                       Controller: ambil kursi
                       View: gambar denah kursi

submit form       →    FormRequest: validasi 1-10 kursi
                       BookingService::createBooking()
                         ├─ lockForUpdate (kunci kursi)
                         ├─ cek kursi sudah terisi
                         ├─ hitung subtotal
                         ├─ PromoService: hitung diskon
                         ├─ simpan Booking (PENDING)
                         ├─ simpan BookingSeat
                         └─ increment promo used_count
                  →    redirect ke halaman pembayaran

kirim bukti       →    simpan file ke storage
                       Payment::create (pending)
                       Booking: isi payment_method

                       (menunggu)            buka /admin/orders
                                             lihat bukti bayar
                                             klik "Verifikasi"
                                             BookingService::verifyPayment()
                                               ├─ Booking → PAID
                                               ├─ Payment → success
                                               └─ Ticket::create() x kursi

buka /my-tickets  →    tampilkan riwayat + e-ticket

                       (saat di studio)      buka /admin/tickets
                                             input kode tiket
                                             BookingService::useTicket()
                                               ├─ Ticket → used
                                               └─ Booking → CONFIRMED (semua tiket)
```

---

## 20. Catatan & Penjelasan Singkat Istilah

### Istilah Teknis yang Dipakai

| Istilah | Arti Sederhana |
|---|---|
| **Migration** | File yang mendefinisikan struktur tabel (seperti blueprints) |
| **Seeder** | Program pengisi data contoh awal ke database |
| **Model** | Representasi satu tabel database di PHP, sekaligus tempat relasi antar tabel |
| **Eloquent** | Fitur ORM Laravel: menulis query database dengan sintaks PHP |
| **Relasi** | Hubungan antar tabel (satu-ke-banyak, banyak-ke-banyak, dll) |
| **Eager Loading (`with()`)** | Mengambil data terkait sekaligus dalam satu query, menghindari N+1 |
| **N+1 Query** | Masalah performa: 1 query + 1 query tambahan untuk tiap baris hasil |
| **Controller** | Kelas yang menerima request dan menentukan halaman mana yang ditampilkan |
| **Service** | Kelas berisi logika bisnis yang dipakai banyak controller |
| **Form Request** | Kelas khusus validasi input form, dengan pesan error custom |
| **Middleware** | Lapisan pemeriksaan yang berjalan sebelum controller (mis. cek role) |
| **Policy** | Aturan/class yang menentukan siapa boleh melakukan apa terhadap sebuah data |
| **View / Blade** | File HTML dengan kode PHP ringan; `{{ }}` berarti "cetak nilai" |
| **Route** | Pemetaan URL ke controller + middleware |
| **Flash message** | Pesan sekali tampil yang dikirimkan ke halaman berikutnya (sukses/error) |
| **Soft Delete** | "Menghapus" tanpa menghapus baris database; ditandai `deleted_at` |
| **DB Transaction** | Sekelompok query yang disimpan semua bersama atau dibatalkan semua bersama |
| **`lockForUpdate()`** | Mengunci baris tabel sementara agar tidak diubah proses lain sampai selesai |
| **Index unik** | Aturan database: nilai kombinasi kolom tadi tidak boleh sama antar baris |
| **CSRF Token** | Token rahasia di form untuk mencegah pengiriman form dari situs lain |
| **Hashing** | Mengubah password menjadi sandi satu arah yang tidak bisa ditebak |
| **Enum (di database)** | Kolom yang hanya boleh berisi nilai dari daftar tetap (mis. status transaksi) |

### Alur pemetaan URL → Controller

| URL | Method | Controller@Method | Middleware |
|---|---|---|---|
| `/` | GET | `HomeController@index` | — |
| `/movies` | GET | `MovieController@index` | — |
| `/movies/{slug}` | GET | `MovieController@show` | — |
| `/schedule` | GET | `ShowtimeController@index` | — |
| `/promo` | GET | `PromoController@index` | — |
| `/contact` | GET | `ContactController@index` | — |
| `/dashboard` | GET | closure (pengarah) | `auth` |
| `/booking/{showtime}/seats` | GET | `BookingController@selectSeat` | `auth` |
| `/booking` | POST | `BookingController@store` | `auth` |
| `/booking/{booking}/payment` | GET/POST | `BookingController@payment` / `processPayment` | `auth` |
| `/booking/{booking}` | GET | `BookingController@show` | `auth` |
| `/booking/{booking}/cancel` | POST | `BookingController@cancel` | `auth` |
| `/my-tickets` | GET | `BookingController@myBookings` | `auth` |
| `/tickets/{ticket}` | GET | `BookingController@ticket` | `auth` |
| `/admin` | GET | `DashboardController@index` | `auth`, `role:admin,kasir` |
| `/admin/orders` | GET | `OrderController@index` | `auth`, `role:admin,kasir` |
| `/admin/orders/{booking}/verify` | POST | `OrderController@verify` | `auth`, `role:admin,kasir` |
| `/admin/tickets` | GET | `TicketController@index` | `auth`, `role:admin,kasir` |
| `/admin/tickets/{ticket}/use` | POST | `TicketController@use` | `auth`, `role:admin,kasir` |
| `/admin/reports` | GET | `ReportController@index` | `auth`, `role:admin,kasir` |
| `/admin/reports/export-pdf` | GET | `ReportController@exportPdf` | `auth`, `role:admin,kasir` |
| `/admin/reports/export-excel` | GET | `ReportController@exportExcel` | `auth`, `role:admin,kasir` |
| `/admin/movies` | GET/POST | `ManageMovieController@index` / `store` | `auth`, `role:admin` |
| `/admin/showtimes` | GET/POST | `ManageShowtimeController@index` / `store` | `auth`, `role:admin` |
| `/admin/studios` | GET/POST | `ManageStudioController@index` / `store` | `auth`, `role:admin` |
| `/admin/promos` | GET/POST | `ManagePromoController@index` / `store` | `auth`, `role:admin` |
| `/admin/users` | GET/POST | `UserController@index` / `store` | `auth`, `role:admin` |

---

## Penutup

Program ini pada dasarnya adalah gabungan dari empat hal:

1. **Data master** (film, studio, kursi, jadwal, promo, user) yang dikelola admin.
2. **Transaksi** yang dijaga statusnya berjenjang agar pembayaran selalu terverifikasi.
3. **Kursi** yang dijaga agar tidak terjadi double booking, berkat pengaman berlapis (kunci baris + cek ulang + index unik database).
4. **Laporan** yang bisa difilter dan diunduh dalam format PDF maupun Excel.

Semua logika bisnis tersebut dikumpulkan di `app/Services` sehingga mudah dibaca, mudah
diuji, dan tidak bercampur dengan kode tampilan.
