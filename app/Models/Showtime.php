<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Showtime (jadwal tayangi film).
 */
class Showtime extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'studio_id',
        'starts_at',
        'ends_at',
        'price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    // ================= RELASI =================

    /** Jadwal ini untuk film tertentu. */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    /** Jadwal ini diputar di studio tertentu. */
    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    /** Banyak transaksi yang terjadi pada jadwal ini. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** Detail kursi yang dipesan pada jadwal ini. */
    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    // ================= SCOPE (filter query yang sering dipakai) =================

    /** Hanya jadwal yang masih bisa dipesan (belum mulai & belum dibatalkan). */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('starts_at', '>', now())->where('status', '!=', 'cancelled');
    }

    // ================= HELPER =================

    /** Daftar kursi yang sudah terisi pada jadwal ini. */
    public function bookedSeatIds(): array
    {
        return $this->bookingSeats->pluck('seat_id')->all();
    }
}
