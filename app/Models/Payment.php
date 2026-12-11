<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Model Payment (riwayat pembayaran transaksi).
 */
class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'user_id',
        'method',
        'amount',
        'status',
        'reference',
        'proof_path',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    /** Pembayaran ini untuk transaksi yang mana. */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** Pembayaran dilakukan oleh user siapa. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Label metode pembayaran dalam bahasa Indonesia. */
    public function methodLabel(): string
    {
        return match ($this->method) {
            'qris' => 'QRIS',
            'bank_transfer' => 'Transfer Bank',
            'cash' => 'Bayar Tunai',
            default => strtoupper($this->method),
        };
    }

    /** URL file bukti pembayaran (jika ada). */
    public function proofUrl(): ?string
    {
        return $this->proof_path
            ? Str::startsWith($this->proof_path, 'http')
                ? $this->proof_path
                : asset('storage/'.ltrim($this->proof_path, '/'))
            : null;
    }
}
