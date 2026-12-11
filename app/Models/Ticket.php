<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Model Ticket (e-ticket).
 */
class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'user_id',
        'ticket_code',
        'seat_code',
        'movie_title',
        'showtime_at',
        'price',
        'status',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'showtime_at' => 'datetime',
            'issued_at' => 'datetime',
        ];
    }

    /** Tiket ini berasal dari transaksi yang mana. */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** Tiket ini milik user siapa. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Membuat kode tiket unik, contoh: TKT-9K2M4P. */
    public static function generateCode(): string
    {
        do {
            $code = 'TKT-'.Str::upper(Str::random(6));
        } while (self::where('ticket_code', $code)->exists());

        return $code;
    }
}
