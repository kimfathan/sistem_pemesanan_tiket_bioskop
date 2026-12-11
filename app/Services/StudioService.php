<?php

namespace App\Services;

use App\Models\Seat;
use App\Models\Studio;
use Illuminate\Support\Facades\DB;

/**
 * Service Studio & Kursi.
 *
 * Logika pembuatan kursi dipakai bersama oleh Controller dan Seeder,
 * supaya hasil kursinya konsisten.
 */
class StudioService
{
    /**
     * Membuat studio beserta semua kursinya dalam satu transaksi.
     *
     * @param  int  $totalRows  jumlah baris kursi
     * @param  int  $seatsPerRow  jumlah kursi per baris
     */
    public function createStudio(string $name, string $code, int $totalRows, int $seatsPerRow): Studio
    {
        return DB::transaction(function () use ($name, $code, $totalRows, $seatsPerRow) {
            $studio = Studio::create([
                'name' => $name,
                'code' => strtoupper($code),
                'total_rows' => $totalRows,
                'total_seats' => $totalRows * $seatsPerRow,
            ]);

            $this->createSeats($studio, $totalRows, $seatsPerRow);

            return $studio;
        });
    }

    /**
     * Membuat kursi-kursi untuk sebuah studio.
     *
     * Aturan tipe kursi:
     * - Baris paling belakang (vip)      : +Rp10.000
     * - Dua baris terakhir (premium)     : +Rp5.000
     * - Sisanya (regular)                : +Rp0
     */
    public function createSeats(Studio $studio, int $totalRows, int $seatsPerRow): void
    {
        // Baris diberi huruf A, B, C, ... (maksimal 20 baris)
        $rows = range('A', chr(ord('A') + $totalRows - 1));

        foreach ($rows as $rowIndex => $rowLabel) {
            for ($number = 1; $number <= $seatsPerRow; $number++) {
                $type = 'regular';
                $priceModifier = 0;

                if ($rowIndex === $totalRows - 1) {
                    $type = 'vip';
                    $priceModifier = 10000;
                } elseif ($rowIndex >= $totalRows - 2) {
                    $type = 'premium';
                    $priceModifier = 5000;
                }

                Seat::create([
                    'studio_id' => $studio->id,
                    'row_label' => $rowLabel,
                    'number' => $number,
                    'seat_code' => $studio->code.$rowLabel.$number,
                    'type' => $type,
                    'price_modifier' => $priceModifier,
                ]);
            }
        }
    }
}
