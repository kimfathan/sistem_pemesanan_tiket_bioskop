<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model User.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $role admin | kasir | penonton
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** Mass assignment: kolom yang boleh diisi lewat form. */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
    ];

    /** Kolom yang disembunyikan saat model di-cast ke array/JSON. */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // password di-hash otomatis oleh Laravel
        ];
    }

    // ================= RELASI (relasi ke tabel lain) =================

    /** Satu user bisa punya banyak booking (transaksi tiket). */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** Satu user bisa punya banyak pembayaran. */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Satu user bisa punya banyak tiket. */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /** Satu user bisa menulis banyak ulasan film. */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ================= HELPER CEK ROLE =================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    /** Admin dan kasir sama-sama boleh masuk ke area manage (staf). */
    public function isStaf(): bool
    {
        return in_array($this->role, ['admin', 'kasir'], true);
    }

    public function isPenonton(): bool
    {
        return $this->role === 'penonton';
    }
}
