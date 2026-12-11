<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Factory untuk membuat user palsu saat menulis pengujian otomatis (testing).
 */
class UserFactory extends Factory
{
    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'penonton',
            'phone' => fake()->numerify('08##########'),
            'address' => fake()->address(),
            'remember_token' => Str::random(10),
        ];
    }

    /** Factory untuk user dengan role admin. */
    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'admin']);
    }

    /** Factory untuk user dengan role kasir. */
    public function kasir(): static
    {
        return $this->state(fn () => ['role' => 'kasir']);
    }

    /** Factory untuk user dengan role penonton. */
    public function penonton(): static
    {
        return $this->state(fn () => ['role' => 'penonton']);
    }

    /** Factory untuk user yang emailnya belum diverifikasi. */
    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
