<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Model Seat (kursi).
 */
class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'studio_id',
        'row_label',
        'number',
        'seat_code',
        'type',
        'price_modifier',
    ];

    /** Kursi berada di dalam satu studio. */
    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    /**
     * Relasi Many-to-Many dengan Booking lewat tabel pivot "booking_seats".
     * Dipakai untuk mencari kursi yang SUDAH TERISI pada suatu jadwal.
     */
    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_seats')->withPivot('price');
    }
}
