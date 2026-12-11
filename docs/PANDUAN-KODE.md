# Panduan Kode — MultiFlex Bioskop

Dokumen ini menjelaskan **bagaimana aplikasi ini bekerja** supaya mudah dipelajari,
terutama bagi yang baru belajar Laravel / PHP.

---

## 1. Alur satu Permintaan (Request)

Setiap kali pengguna membuka halaman, urutannya selalu sama:

```
Browser (klik link / kirim form)
        │
        ▼
ROUTE (routes/web.php)          → URL dipetakan ke Controller + middleware
        │
        ▼
MIDDLEWARE (app/Http/Middleware) → cek: sudah login? role-nya cocok?
        │
        ▼
FORM REQUEST (app/Http/Requests) → validasi input (dicek sebelum masuk ke Controller)
        │
        ▼
CONTROLLER (app/Http/Controllers) → mengatur alur: ambil data, panggil Service, pilih View
        │
        ▼
SERVICE (app/Services)            → logika bisnis (hitung harga, transaksi, diskon)
        │
        ▼
MODEL (app/Models)                →/query database lewat Eloquent (relasi, with(), dll)
        │
        ▼
VIEW (resources/views)            → HTML yang dikirim ke browser (Blade)
```

**Contoh nyata: penonton menekan tombol "Pesan Tiket"**

1. `routes/web.php` → `Route::get('/booking/{showtime}/seats', [BookingController::class, 'selectSeat'])`
2. Middleware `auth` memastikan penonton sudah login.
3. `BookingController@selectSeat` mengambil `$showtime` (beserta `movie` & `studio`) dan daftar kursi.
4. `BookingController@store` (setelah form dikirim) memanggil `BookingService::createBooking()`.
5. `BookingService` membungkus seluruh proses di `DB::transaction()`.
6. View `booking/select-seat.blade.php` menampilkan denah kursi.

---

## 2. Kenapa Ada Service Class?

Aturan bakunya: **Controller mengatur, Service bekerja.**

|IBLET | TANGGUNG JAWAB |
|---|---|
| Controller | Menerima request, memanggil service/model, memilih view, mengirim flash message |
| Service | Logika bisnis: hitung harga, cek kursi kosong, ubah status transaksi |
| Model | Struktur data + relasi antar tabel + query Eloquent |

Contoh: `BookingController` tidak boleh menulis sendiri rumus `total = subtotal - diskon + biaya layanan`.
Rumus itu ada di `BookingService` & `PromoService`, sehingga bisa dipakai ulang dan lebih mudah diuji.

---

## 3. Penjelasan Folder

### `app/Models`
Satu file per tabel. Di dalamnya ada:
- `$fillable` → kolom yang boleh diisi dari form.
- `casts()` → mengubah tipe data otomatis (mis. `price` jadi integer, `deleted_at` jadi tanggal).
- **Relasi**: `hasMany` (1 ke banyak), `belongsTo` (banyak ke 1), `belongsToMany` (banyak ke banyak).
- Method pembantu, mis. `statusLabel()` agar tampilan status di view tidak perlu logika berulang.

Contoh relasi Many-to-Many:

```php
// Movie punya banyak genre, dan genre punya banyak movie
public function genres(): BelongsToMany
{
    return $this->belongsToMany(Genre::class, 'genre_movie');
}
```

### `app/Http/Requests`
Tempat aturan validasi. Controller jadi lebih ringkas dan pesan error otomatis ramah.

```php
public function rules(): array
{
    return [
        'title' => ['required', 'string', 'max:150'],
        'genres' => ['required', 'array', 'min:1'],
        'genres.*' => ['exists:genres,id'],
    ];
}
```

### `app/Http/Middleware`
`EnsureUserHasRole` dipakai seperti ini di `routes/web.php`:

```php
Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    // hanya admin & kasir yang boleh masuk
});
```

### `app/Policies`
Aturan **siapa boleh melihat data siapa**. Dipakai di controller dengan:

```php
$this->authorize('view', $booking);   // 403 kalau bukan pemiliknya
```

Tanpa Policy, penonton bisa mengutak-atik ID di URL (`/booking/12`) dan melihat transaksi orang lain.

### `app/Services`
- `BookingService` — transaksi tiket (buat, verifikasi, batalkan, terbitkan tiket).
- `PromoService` — cari & hitung diskon.
- `StudioService` — buat studio beserta kursinya.
- `ReportService` — rekapitulasi laporan + unduh PDF/Excel.

---

## 4. Alur Status Transaksi

```
PENDING  ──► PAID  ──► CONFIRMED
   │          │
   │          └── tiket terbit otomatis (satu tiket per kursi)
   │
   └──► CANCELLED / EXPIRED / REFUNDED
```

| Status | Arti | Siapa yang mengubah |
|---|---|---|
| `pending` | Transaksi dibuat, menunggu verifikasi pembayaran | Sistem (saat user memesan) |
| `paid` | Kasir sudah memverifikasi pembayaran, tiket terbit | Kasir |
| `confirmed` | Tiket sudah dipakai (check-in di studio) | Kasir |
| `cancelled` | Dibatalkan, kursi dilepas | Penonton (pemilik) / Kasir |
| `expired` | Tidak dibayar sampai batas waktu | Admin |
| `refunded` | Pembayaran dikembalikan | Admin |

Semua perubahan status ini memanggil method milik `BookingService`, bukan langsung
`$booking->update([...])` di controller.

---

## 5. Contoh: Menambah Fitur Baru

Contoh: menambah field "durasi trailer" (detik) pada tabel `movies`.

**Langkah 1 — buat migration**

```bash
php artisan make:migration add_trailer_duration_to_movies_table
```

```php
Schema::table('movies', function (Blueprint $table) {
    $table->unsignedSmallInteger('trailer_duration')->nullable()->after('trailer_url');
});
```

**Langkah 2 — daftarkan di model**

```php
// app/Models/Movie.php
protected $fillable = [
    // ... kolom lainnya
    'trailer_duration',
];
```

**Langkah 3 — validasi di Form Request**

```php
// app/Http/Requests/MovieRequest.php
'trailer_duration' => ['nullable', 'integer', 'min:1', 'max:3600'],
```

**Langkah 4 — form di view**

```blade
<div class="mb-3">
    <label for="trailer_duration">Durasi Trailer (detik)</label>
    <input type="number" name="trailer_duration" id="trailer_duration"
           class="form-control" value="{{ old('trailer_duration', $movie->trailer_duration) }}">
</div>
```

**Langkah 5 — jalankan migration**

```bash
php artisan migrate
```

---

## 6. Perintah Laravel yang Sering Dipakai

| Perintah | Kegunaan |
|---|---|
| `php artisan serve` | Menjalankan server pengembangan di http://localhost:8000 |
| `php artisan migrate` | Menjalankan migration (membuat / mengubah tabel) |
| `php artisan migrate:fresh --seed` | Menghapus & membuat ulang tabel + mengisi data contoh |
| `php artisan route:list` | Melihat semua URL dan middleware-nya |
| `php artisan tinker` | Terminal untuk mencoba query Eloquent |
| `php artisan make:model Film` | Membuat model baru |
| `php artisan make:controller FilmController` | Membuat controller baru |
| `php artisan make:request FilmRequest` | Membuat Form Request untuk validasi |
| `php artisan make:policy FilmPolicy` | Membuat Policy (aturan hak akses) |
| `php artisan make:migration create_films_table` | Membuat file migration |
| `php artisan storage:link` | Menghubungkan folder `storage/app/public` ke `public/storage` |
| `php artisan test` | Menjalankan seluruh pengujian otomatis |

---

## 7. Tips Menulis Kode yang Mudah Dijaga

1. **Satu baris = satu KFIDE** di dalam method. Jangan menumpuk banyak operasi dalam satu baris.
2. **Pakai nama yang jelas**: `$booking`, bukan `$b`; `$showtime`, bukan `$s`.
3. **Komentar menjelaskan "kenapa", bukan "apa"**. Kode sudah jelas menunjukkan "apa".
   ```php
   // ❌ Kurang membantu
   $total = $subtotal - $discount + 3000;

   // ✅ Lebih baik
   // Biaya layanan selalu Rp3.000 per transaksi (lihat BookingService::SERVICE_FEE).
   $total = $subtotal - $discount + self::SERVICE_FEE;
   ```
4. **Jangan query di dalam loop** — gunakan `with()` (Eager Loading) agar tidak terjadi N+1 Query.
5. **Validasi selalu di Form Request**, jangan validating manual di controller.
6. **Semua transaksi database yang menyentuh >1 tabel dibungkus `DB::transaction()`** supaya data tidak setengah jadi.

---

## 8. Menjalankan Pengujian

```bash
php artisan test
```

File pengujian yang tersedia:

| File | Yang diuji |
|---|---|
| `tests/Feature/BookingFlowTest.php` | Alur pesan → verifikasi kasir → tiket terbit, kursi ganda, promo, pembatalan |
| `tests/Feature/AccessControlTest.php` | Middleware role & Policy (user tidak bisa accessing data orang lain) |
| `tests/Feature/ReportTest.php` | Halaman laporan, filter, unduh PDF & Excel |
| `tests/Feature/ExampleTest.php` | Halaman publik terbuka tanpa error |
| `tests/Feature/Auth/*` | Login, register, lupa password (dari Laravel Breeze) |
