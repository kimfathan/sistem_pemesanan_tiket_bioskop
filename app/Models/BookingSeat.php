<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model BookingSeat (detail kursi yang dipesan pada sebuah transaksi).
 */
class BookingSeat extends Model
{
    use HasFactory;

    protected $fillable = ['booking_id', 'showtime_id', 'seat_id', 'price'];

    /** Detail kursi ini milik transaksi yang mana. */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** Detail kursi ini untuk jadwal tayang yang mana. */
    public function showtime(): BelongsTo
    {
        return $this->belongsTo(Showtime::class);
    }

    /** Kursi fisik yang dipesan. */
    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }
}
