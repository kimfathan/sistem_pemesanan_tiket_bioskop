<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder untuk data User.
 *
 * Menghasilkan akun pengujian untuk masing-masing role:
 * - admin   : admin@bioskop.test   / password
 * - kasir   : kasir@bioskop.test   / password
 * - penonton: penonton@bioskop.test / password
 *
 * Password semua akun: "password"
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ================= ADMIN =================
        User::updateOrCreate(
            ['email' => 'admin@bioskop.test'],
            [
                'name' => 'Admin Bioskop',
                'password' => 'password', // otomatis di-hash oleh model User
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka No. 1, Jakarta',
            ]
        );

        // ================= KASIR =================
        User::updateOrCreate(
            ['email' => 'kasir@bioskop.test'],
            [
                'name' => 'Kasir Satu',
                'password' => 'password',
                'role' => 'kasir',
                'phone' => '081234567891',
                'address' => 'Jl. Merdeka No. 2, Jakarta',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir2@bioskop.test'],
            [
                'name' => 'Kasir Dua',
                'password' => 'password',
                'role' => 'kasir',
                'phone' => '081234567892',
                'address' => 'Jl. Merdeka No. 3, Jakarta',
            ]
        );

        // ================= PENONTON =================
        $penonton = [
            ['Penonton Satu', 'penonton@bioskop.test', '081234567893'],
            ['Penonton Dua', 'budi@bioskop.test', '081234567894'],
            ['Penonton Tiga', 'siti@bioskop.test', '081234567895'],
            ['Penonton Empat', 'andi@bioskop.test', '081234567896'],
        ];

        foreach ($penonton as [$name, $email, $phone]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => 'password',
                    'role' => 'penonton',
                    'phone' => $phone,
                    'address' => 'Jl. Melati No. 10, Jakarta',
                ]
            );
        }
    }
}
