<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Studio (ruangan bioskop).
 */
class Studio extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'total_rows', 'total_seats'];

    /** Satu studio memiliki banyak kursi (relasi One-to-Many). */
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    /** Satu studio dipakai oleh banyak jadwal tayang. */
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }
}
