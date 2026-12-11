<?php

namespace App\Services;

use App\Models\Promo;
use Illuminate\Support\Facades\DB;

/**
 * Service untuk-ol Promo (kode diskon).
 *
 * Controller tidak boleh memuat logika bisnis yang rumit.
 * Semua perhitungan diskon dikumpulkan di sini.
 */
class PromoService
{
    /**
     * Mencari promo berdasarkan kode promo yang diketik user.
     *
     * Return null kalau kodenya tidak ada / sudah tidak berlaku.
     */
    public function findUsablePromo(?string $code, int $total): ?Promo
    {
        if (blank($code)) {
            return null;
        }

        $promo = Promo::whereRaw('UPPER(code) = ?', [strtoupper(trim($code))])->first();

        // Promo tidak ada -> tidak ada diskon
        if (! $promo) {
            return null;
        }

        // Promo tidak aktif / tanggalnya sudah lewat / kuotanya habis
        if (! $promo->isUsable()) {
            return null;
        }

        // Total belanja tidak memenuhi syarat minimal promo
        if ($total < $promo->min_total) {
            return null;
        }

        return $promo;
    }

    /**
     * Menghitung besaran diskon dari sebuah promo.
     */
    public function calculateDiscount(?Promo $promo, int $total): int
    {
        if (! $promo) {
            return 0;
        }

        return $promo->calculateDiscount($total);
    }

    /**
     * Menambah penghitung pemakaian promo.
     * Dipanggil di dalam DB::transaction yang sama dengan pembuatan booking.
     */
    public function incrementUsage(Promo $promo): void
    {
        DB::table('promos')->where('id', $promo->id)->increment('used_count');
    }
}
