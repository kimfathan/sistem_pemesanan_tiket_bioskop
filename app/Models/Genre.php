<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Model Genre (jenis film: Action, Drama, Sci-Fi, ...).
 */
class Genre extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    /** Relasi Many-to-Many dengan Movie (sisi sebaliknya dari pivot genre_movie). */
    public function movies(): BelongsToMany
    {
        return $this->belongsToMany(Movie::class, 'genre_movie');
    }
}
