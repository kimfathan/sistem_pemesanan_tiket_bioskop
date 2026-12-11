<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Movie (film).
 *
 * @property int $id
 * @property string $title
 * @property int $price
 */
class Movie extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'synopsis',
        'director',
        'cast',
        'duration_minutes',
        'rating',
        'release_date',
        'poster_path',
        'trailer_url',
        'price',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'decimal:1',
            'release_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    // ================= RELASI =================

    /**
     * Relasi Many-to-Many dengan Genre.
     * through() menunjuk ke tabel pivot "genre_movie".
     */
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'genre_movie');
    }

    /** Satu film punya banyak jadwal tayang. */
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }

    /** Satu film bisa punya banyak ulasan. */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ================= HELPER =================

    /** Label status dalam bahasa Indonesia, untuk ditampilkan di tabel. */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'playing' => 'Sedang Tayang',
            'archived' => 'Arsip',
            default => ucfirst($this->status),
        };
    }

    /** Cover film. Kalau tidak ada file poster, pakai gambar bawaan. */
    public function posterUrl(): string
    {
        if ($this->poster_path) {
            // File di folder public (mis. images/movies/xxx.svg)
            if (str_starts_with($this->poster_path, 'images/')) {
                return asset($this->poster_path);
            }

            // File di Laravel Storage
            if (str_starts_with($this->poster_path, 'http')) {
                return $this->poster_path;
            }

            return asset('storage/'.ltrim($this->poster_path, '/'));
        }

        return asset('images/movies/placeholder.svg');
    }
}
