<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk data Promo (kode diskon).
 */
class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'code' => 'HEMAT10',
                'name' => 'Diskon 10%',
                'description' => 'Potongan 10% untuk semua tiket, maksimal potongan Rp20.000.',
                'discount_percent' => 10,
                'max_discount' => 20000,
                'min_total' => 50000,
                'quota' => 100,
                'used_count' => 0,
                'starts_at' => now()->subDays(7)->toDateString(),
                'ends_at' => now()->addMonths(3)->toDateString(),
                'is_active' => true,
            ],
            [
                'code' => 'NEWUSER',
                'name' => 'Promo User Baru',
                'description' => 'Potongan Rp15.000 untuk pengguna baru yang melakukan pemesanan pertama.',
                'discount_percent' => 0,
                'max_discount' => 15000,
                'min_total' => 40000,
                'quota' => 50,
                'used_count' => 0,
                'starts_at' => now()->subDays(3)->toDateString(),
                'ends_at' => now()->addMonth()->toDateString(),
                'is_active' => true,
            ],
            [
                'code' => 'WEEKEND20',
                'name' => 'Diskon Akhir Pekan 20%',
                'description' => 'Potongan 20% untuk pembelian minimal Rp100.000.',
                'discount_percent' => 20,
                'max_discount' => 50000,
                'min_total' => 100000,
                'quota' => 30,
                'used_count' => 0,
                'starts_at' => now()->subDays(1)->toDateString(),
                'ends_at' => now()->addWeeks(4)->toDateString(),
                'is_active' => true,
            ],
            [
                'code' => 'LAMA',
                'name' => 'Promo Kadaluarsa',
                'description' => 'Promo contoh yang sudah tidak berlaku (untuk uji tampilan).',
                'discount_percent' => 15,
                'max_discount' => 10000,
                'min_total' => 30000,
                'quota' => 10,
                'used_count' => 10,
                'starts_at' => now()->subMonths(3)->toDateString(),
                'ends_at' => now()->subMonth()->toDateString(),
                'is_active' => false,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::updateOrCreate(['code' => $promo['code']], $promo);
        }
    }
}
