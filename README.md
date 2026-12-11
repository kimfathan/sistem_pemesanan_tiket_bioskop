# MultiFlex Bioskop — Sistem Pemesanan Tiket Bioskop

Proyek Tugas Akhir (pengganti UAS) mata kuliah **Pemrograman Web Lanjut / Framework Laravel**.
Aplikasi web untuk memesan tiket bioskop dengan 3 role: **Admin**, **Kasir**, dan **Penonton**.

---

## 1. Fitur Utama

| Modul | Keterangan |
|---|---|
| Halaman Publik | Beranda, daftar film (filter genre + pencarian), detail film, jadwal tayang, promo, kontak |
| Alur Pemesanan | pilih jadwal → pilih kursi → ringkasan & promo → bayar + unggah bukti → verifikasi kasir → e-ticket |
| Dashboard Admin | kelola film, jadwal tayang, studio & kursi, promo, pengguna |
| Dashboard Kasir | verifikasi pembayaran, check-in tiket, laporan transaksi |
| Laporan | rekapitulasi transaksi dengan filter rentang tanggal & status, unduh **PDF** dan **Excel (CSV)** |
| Keamanan | autentikasi (Laravel Breeze), **middleware** per role, **Policy** untuk kepemilikan data |

### Alur status transaksi (berjenjang)

```
pending  ──(kasir verifikasi pembayaran)──►  paid  ──(tiket di-check-in)──►  confirmed
   │
   └──(dibatalkan / tidak dibayar)──►  cancelled  /  expired  /  refunded
```

---

## 2. Cara Menjalankan (Instalasi)

Prasyarat: **PHP 8.3+**, **Composer**, dan (opsional) Node.js.

```bash
# 1. Ambil dependensi PHP
composer install

# 2. Siapkan file .env dan kunci enkripsi
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# 3. Siapkan database + data contoh
php artisan migrate --seed

# 4. (Penting bila memakai MySQL) jalankan dulu:
#    - import file SQL / buat database `db_tiket_bioskop`
#    - ubah DB_CONNECTION=mysql pada file .env lalu aktifkan DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 5. (Opsional) aktifkan penyimpanan file upload
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Buka **http://localhost:8000** di browser.

> **Catatan:** secara default aplikasi memakai **SQLite** (`database/database.sqlite`) supaya bisa
> langsung dijalankan tanpa server database tambahan. Untuk memakai MySQL (MAMP), ubah
> `DB_CONNECTION=mysql` pada `.env`.

### Perintah yang sering dipakai

```bash
php artisan migrate:fresh --seed   # reset database + isi data contoh
php artisan serve                  # jalankan server
php artisan route:list             # lihat daftar URL
```

---

## 3. Akun Pengujian

Semua akun memakai password: **`password`**

| Role | Email | Halaman |
|---|---|---|
| Admin | `admin@bioskop.test` | `/admin` (kelola semua data) |
| Kasir | `kasir@bioskop.test` | `/admin` (verifikasi bayar, check-in, laporan) |
| Penonton | `penonton@bioskop.test` | `/` (memesan tiket) |

Additional akun penonton: `budi@bioskop.test`, `siti@bioskop.test`, `andi@bioskop.test`.

---

## 4. ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "memesan"
    USERS ||--o{ PAYMENTS : "membayar"
    USERS ||--o{ TICKETS : "memiliki"
    USERS ||--o{ REVIEWS : "menulis"
    MOVIES ||--o{ SHOWTIMES : "ditayangkan"
    MOVIES ||--o{ REVIEWS : "diulas"
    MOVIES }o--o{ GENRES : "genre_movie (M2M)"
    STUDIOS ||--o{ SEATS : "memiliki"
    STUDIOS ||--o{ SHOWTIMES : "menampilkan"
    SHOWTIMES ||--o{ BOOKINGS : "dipesan"
    SHOWTIMES ||--o{ BOOKING_SEATS : "kursi terisi"
    SEATS ||--o{ BOOKING_SEATS : "dipesan"
    BOOKINGS ||--o{ BOOKING_SEATS : "detail kursi"
    BOOKINGS ||--o{ PAYMENTS : "riwayat bayar"
    BOOKINGS ||--o{ TICKETS : "tiket terbit"
    PROMOS ||--o{ BOOKINGS : "dipakai"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin|kasir|penonton"
        string phone
        text address
    }
    MOVIES {
        bigint id PK
        string title
        string slug UK
        text synopsis
        string director
        string cast
        int duration_minutes
        decimal rating
        date release_date
        string poster_path
        int price
        enum status "draft|playing|archived"
        boolean is_featured
        timestamp deleted_at "soft delete"
    }
    GENRES {
        bigint id PK
        string name
        string slug UK
    }
    STUDIOS {
        bigint id PK
        string name
        string code UK
        int total_rows
        int total_seats
    }
    SEATS {
        bigint id PK
        bigint studio_id FK
        string row_label
        int number
        string seat_code UK
        enum type "regular|premium|vip"
        int price_modifier
    }
    SHOWTIMES {
        bigint id PK
        bigint movie_id FK
        bigint studio_id FK
        datetime starts_at
        datetime ends_at
        int price
        enum status
    }
    BOOKINGS {
        bigint id PK
        string booking_code UK
        bigint user_id FK
        bigint showtime_id FK
        bigint promo_id FK
        int total_seats
        int subtotal
        int discount
        int service_fee
        int total
        enum status
        enum payment_method
        timestamp paid_at
        timestamp cancelled_at
        timestamp deleted_at "soft delete"
    }
    BOOKING_SEATS {
        bigint id PK
        bigint booking_id FK
        bigint showtime_id FK
        bigint seat_id FK
        int price
    }
    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        bigint user_id FK
        enum method
        int amount
        enum status
        string reference
        string proof_path
    }
    TICKETS {
        bigint id PK
        bigint booking_id FK
        bigint user_id FK
        string ticket_code UK
        string seat_code
        string movie_title
        datetime showtime_at
        int price
        enum status "issued|used|void"
    }
    PROMOS {
        bigint id PK
        string code UK
        string name
        int discount_percent
        int max_discount
        int min_total
        int quota
        int used_count
        date starts_at
        date ends_at
        boolean is_active
    }
    REVIEWS {
        bigint id PK
        bigint user_id FK
        bigint movie_id FK
        tinyint rating
        text comment
    }
```

Jumlah tabel: **13** (memenuhi syarat minimal 6 tabel), relasi **One-to-Many** dan **Many-to-Many**
(`movies` ↔ `genres` melalui tabel pivot `genre_movie`).

---

## 5. Struktur Folder Penting

```
app/
├── Http/
│   ├── Controllers/          # Controller: mengatur alur HTTP
│   │   └── Auth/             # Controller autentikasi (dari Laravel Breeze)
│   ├── Middleware/           # EnsureUserHasRole (pembatas role)
│   ├── Requests/             # Validasi form (Form Request)
├── Models/                   # Model Eloquent + relasi antar tabel
├── Policies/                 # Aturan siapa boleh melihat/mengubah data
└── Services/                 # Logika bisnis (tidak ditumpuk di Controller)
database/
├── migrations/               # Struktur tabel
└── seeders/                  # Data contoh (termasuk user tiap role)
resources/views/              # Tampilan Blade
routes/web.php                # Daftar URL + middleware
public/css/style.css          # Tampilan kustom (tema gelap bioskop)
docs/PANDUAN-KODE.md           # Penjelasan cara kerja kode (untuk belajar)
```

---

## 6. Penjelasan Singkat Fitur Teknis

| Ketentuan | Implementasi |
|---|---|
| Multi-role (min. 3) | `admin`, `kasir`, `penonton` — dicek oleh middleware `role:admin,kasir` |
| Transaksi berjenjang | `BookingService`: pending → paid → confirmed |
| Pelaporan | `ReportService` + filter tanggal/status, export PDF (dompdf) & Excel (CSV) |
| Migrations & Seeders | 13 migration + 7 seeder (data film, studio, jadwal, transaksi contoh) |
| Eager Loading | `with('genres')`, `with('showtime.movie')` dipakai di controller & seeder |
| Soft Deletes | Tabel `movies` dan `bookings` (transaksi utama) |
| Form Request | Semua form divalidasi lewat `app/Http/Requests` |
| Service Class | `BookingService`, `PromoService`, `StudioService`, `ReportService` |
| Blade Component & Template | `layouts/app`, `layouts/admin`, `layouts/guest` + komponen `x-alert`, `x-stat-card`, `x-movie-card`, `x-empty-state` |
| Starter Kit Auth | Laravel Breeze (login, register, lupa password) |
| Middleware | `EnsureUserHasRole` |
| Policy | `BookingPolicy`, `TicketPolicy`, `MoviePolicy`, `PromoPolicy` |
| `DB::transaction()` | Pembuatan booking, verifikasi pembayaran, pembuatan studio |
| Upload File (Storage) | Poster film (`posters/`) & bukti bayar (`payment-proofs/`) di disk `public` |

---

## 7. Pembagian Tugas-Modul (contoh)

| Anggota | Modul | Isi |
|---|---|---|
| Anggota 1 | Modul Film & Jadwal | Migration `movies`, `genres`, `genre_movie`, `studios`, `seats`, `showtimes`; `ManageMovieController`, `ManageShowtimeController`, `ManageStudioController`; halaman `/admin/movies`, `/admin/showtimes`, `/admin/studios` |
| Anggota 2 | Modul Transaksi & Pelaporan | Migration `bookings`, `booking_seats`, `payments`, `tickets`, `promos`, `reviews`; `BookingController`, `OrderController`, `TicketController`, `ReportController`; halaman `/booking/*`, `/admin/orders`, `/admin/tickets`, `/admin/reports` |

> Ganti nama anggota dengan nama asli dan sesuaikan dengan pembagian yang sebenarnya.

---

## 8. Dokumentasi Pendek (isi file PDF yang dikumpulkan)

1. **ERD** — bagian 4 README ini (bisa di-export dari Mermaid ke PNG).
2. **Pembagian modul per mahasiswa** — bagian 7.
3. **Screenshot alur aplikasi** — beranda → daftar film → pilih kursi → checkout → dashboard kasir → laporan.
4. **Catatan pengujian** — jalankan `php artisan migrate --seed` lalu coba ketiga role dengan akun di bagian 3.

---

## 9. Git & Repository Online

Proyek ini memakai **Git** (sudah disiapkan commit pertama). Agar memenuhi ketentuan
"Proyek wajib dikerjakan menggunakan Git dan diunggah ke repositori GitHub / GitLab":

```bash
# 1. Buat repository baru di GitHub (Public) atau GitLab
# 2. Hubungkan dan unggah:
git remote add origin https://github.com/USERNAME/sistem-pemesanan-tiket-bioskop.git
git branch -M main
git push -u origin main

# 3. Undang dosen sebagai Collaborator (Settings -> Collaborators) di GitHub,
#    atau masukkan sebagai Member di GitLab.
```

Tips agar riwayat commit terlihat jelas sebagai pembagian kerja:

- Hindari satu commit besar untuk semua fitur. Commit per modul, contoh:
  `feat: modul film, jadwal tayang, dan studio` / `feat: modul transaksi, tiket, dan laporan`.
- Cantumkan nama anggota pada baris akhir pesan commit agar jelas siapa yang mengerjakan modul tersebut.
- Gabungkan pull request dari masing-masing anggota ke branch `main`, supaya **Commit History**
  tetap menunjukkan kontribusi setiap orang.

