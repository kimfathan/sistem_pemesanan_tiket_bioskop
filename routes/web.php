<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManageMovieController;
use App\Http\Controllers\ManagePromoController;
use App\Http\Controllers\ManageShowtimeController;
use App\Http\Controllers\ManageStudioController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShowtimeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Daftar URL aplikasi.
|
| - URL tanpa middleware  : bisa dibuka siapa saja (halaman publik)
| - middleware 'auth'     : harus login dulu
| - middleware 'role:...' : harus login DAN punya role yang sesuai
|
*/

// ============ HALAMAN PUBLIK ============
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{slug}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/schedule', [ShowtimeController::class, 'index'])->name('showtimes.index');
Route::get('/promo', [PromoController::class, 'index'])->name('promos.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

/*
| Route autentikasi (login, register, logout, lupa password)
| berasal dari Laravel Breeze.
*/
require __DIR__.'/auth.php';

/*
| Halaman tujuan setelah berhasil login.
| Admin & kasir -> dashboard, penonton -> halaman depan.
*/
Route::get('/dashboard', function () {
    return auth()->user()?->isStaf()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('dashboard');

// ============ HALAMAN PENONTON (harus login) ============
Route::middleware('auth')->group(function () {

    // Alur pemesanan tiket
    Route::get('/booking/{showtime}/seats', [BookingController::class, 'selectSeat'])->name('booking.seats');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{booking}/payment', [BookingController::class, 'payment'])->name('booking.payment');
    Route::post('/booking/{booking}/payment', [BookingController::class, 'processPayment'])->name('booking.payment.process');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.detail');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');

    // Tiket saya
    Route::get('/my-tickets', [BookingController::class, 'myBookings'])->name('booking.my');
    Route::get('/tickets/{ticket}', [BookingController::class, 'ticket'])->name('tickets.show');
});

/*
|--------------------------------------------------------------------------
| Area Admin & Kasir
|--------------------------------------------------------------------------
| Middleware 'role:admin,kasir' artinya hanya user dengan role admin
| atau kasir yang boleh membuka URL di dalam group ini.
*/
Route::middleware(['auth', 'role:admin,kasir'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Transaksi / pesanan (verifikasi pembayaran)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{booking}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{booking}/verify', [OrderController::class, 'verify'])->name('orders.verify');
    Route::post('/orders/{booking}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::delete('/orders/{booking}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // Tiket & check-in
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('/tickets/{ticket}/use', [TicketController::class, 'use'])->name('tickets.use');

    // Laporan (filter tanggal/status + unduh PDF & Excel)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    // ============ KHUSUS ADMIN ============
    Route::middleware('role:admin')->group(function () {

        // Kelola film
        Route::get('/movies', [ManageMovieController::class, 'index'])->name('movies.index');
        Route::get('/movies/create', [ManageMovieController::class, 'create'])->name('movies.create');
        Route::post('/movies', [ManageMovieController::class, 'store'])->name('movies.store');
        Route::get('/movies/{movie}/edit', [ManageMovieController::class, 'edit'])->name('movies.edit');
        Route::put('/movies/{movie}', [ManageMovieController::class, 'update'])->name('movies.update');
        Route::delete('/movies/{movie}', [ManageMovieController::class, 'destroy'])->name('movies.destroy');
        Route::post('/movies/{id}/restore', [ManageMovieController::class, 'restore'])->name('movies.restore');

        // Kelola jadwal tayang
        Route::get('/showtimes', [ManageShowtimeController::class, 'index'])->name('showtimes.index');
        Route::get('/showtimes/create', [ManageShowtimeController::class, 'create'])->name('showtimes.create');
        Route::post('/showtimes', [ManageShowtimeController::class, 'store'])->name('showtimes.store');
        Route::get('/showtimes/{showtime}/edit', [ManageShowtimeController::class, 'edit'])->name('showtimes.edit');
        Route::put('/showtimes/{showtime}', [ManageShowtimeController::class, 'update'])->name('showtimes.update');
        Route::delete('/showtimes/{showtime}', [ManageShowtimeController::class, 'destroy'])->name('showtimes.destroy');

        // Kelola studio & kursi
        Route::get('/studios', [ManageStudioController::class, 'index'])->name('studios.index');
        Route::get('/studios/create', [ManageStudioController::class, 'create'])->name('studios.create');
        Route::post('/studios', [ManageStudioController::class, 'store'])->name('studios.store');
        Route::get('/studios/{studio}/edit', [ManageStudioController::class, 'edit'])->name('studios.edit');
        Route::delete('/studios/{studio}', [ManageStudioController::class, 'destroy'])->name('studios.destroy');

        // Kelola promo
        Route::get('/promos', [ManagePromoController::class, 'index'])->name('promos.index');
        Route::get('/promos/create', [ManagePromoController::class, 'create'])->name('promos.create');
        Route::post('/promos', [ManagePromoController::class, 'store'])->name('promos.store');
        Route::get('/promos/{promo}/edit', [ManagePromoController::class, 'edit'])->name('promos.edit');
        Route::put('/promos/{promo}', [ManagePromoController::class, 'update'])->name('promos.update');
        Route::delete('/promos/{promo}', [ManagePromoController::class, 'destroy'])->name('promos.destroy');

        // Kelola user
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
