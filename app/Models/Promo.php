<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Promo (kode diskon).
 */
class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'discount_percent',
        'max_discount',
        'min_total',
        'quota',
        'used_count',
        'starts_at',
        'ends_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /** Transaksi yang memakai promo ini. */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** Promo masih bisa dipakai? (aktif, tanggalnya valid, dan kuota belum habis). */
    public function isUsable(): bool
    {
        $today = now()->startOfDay();

        return $this->is_active
            && $this->starts_at <= $today
            && $this->ends_at >= $today
            && ($this->quota === 0 || $this->used_count < $this->quota);
    }

    /**
     * Menghitung potongan diskon dari sebuah total belanja.
     *
     * Logikanya:
     * 1. Potongan = total * diskon persen / 100
     * 2. Kalau ada batas maksimum potongan, dipotong sampai batas itu
     * 3. Kalau total belanja di bawah minimal, tidak ada diskon sama sekali
     */
    public function calculateDiscount(int $total): int
    {
        if ($total < $this->min_total) {
            return 0;
        }

        $discount = (int) round($total * ($this->discount_percent / 100));

        if ($this->max_discount > 0 && $discount > $this->max_discount) {
            $discount = $this->max_discount;
        }

        return min($discount, $total);
    }
}
