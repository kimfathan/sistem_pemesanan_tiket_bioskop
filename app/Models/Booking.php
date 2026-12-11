<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Model Booking (transaksi pemesanan tiket).
 *
 * @property int $id
 * @property string $booking_code
 * @property string $status
 * @property int $total
 */
class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_code',
        'user_id',
        'showtime_id',
        'promo_id',
        'total_seats',
        'subtotal',
        'discount',
        'service_fee',
        'total',
        'status',
        'payment_method',
        'note',
        'paid_at',
        'confirmed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    // ================= RELASI =================

    /** Transaksi ini dibuat oleh user siapa. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Transaksi ini untuk jadwal tayang yang mana. */
    public function showtime(): BelongsTo
    {
        return $this->belongsTo(Showtime::class);
    }

    /** Promo yang dipakai (kalau ada). */
    public function promo(): BelongsTo
    {
        return $this->belongsTo(Promo::class);
    }

    /** Detail kursi yang dipesan. */
    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    /** Riwayat pembayaran transaksi ini. */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Tiket yang terbit untuk transaksi ini. */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /** Pembayaran terakhir (untuk menampilkan metode pembayaran di daftar). */
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    // ================= SCOPE =================

    /** Filter transaksi berdasarkan rentang tanggal & status (dipakai di halaman laporan). */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        // Filter rentang tanggal dibuat
        if (! empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        // Filter rentang tanggal & jam selesai (maksimum tanggal dibuat)
        if (! empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        // Filter berdasarkan status transaksi
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter berdasarkan nama film
        if (! empty($filters['movie'])) {
            $query->whereHas('showtime.movie', fn (Builder $q) => $q->where('title', 'like', '%'.$filters['movie'].'%'));
        }

        return $query;
    }

    // ================= HELPER =================

    /** Label status dalam bahasa Indonesia. */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'paid' => 'Sudah Dibayar',
            'confirmed' => 'Tiket Digunakan',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kedaluwarsa',
            'refunded' => 'Dikembalikan',
            default => ucfirst($this->status),
        };
    }

    /** Warna badge Bootstrap sesuai status (dipakai di tabel). */
    public function statusColor(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'paid' => 'success',
            'confirmed' => 'primary',
            'cancelled', 'expired' => 'secondary',
            'refunded' => 'dark',
            default => 'secondary',
        };
    }

    /** Transaksi baru saja dibuat & belum diverifikasi kasir. */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /** Apakah transaksi ini masih bisa dibatalkan oleh user. */
    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'paid'], true);
    }

    /**
     * Membuat kode booking unik, contoh: BKG-8F3K2A.
     */
    public static function generateCode(): string
    {
        do {
            $code = 'BKG-'.Str::upper(Str::random(6));
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }
}
