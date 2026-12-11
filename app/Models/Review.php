<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Review (ulasan film).
 */
class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'movie_id', 'rating', 'comment'];

    /** Ulasan ini ditulis oleh user siapa. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Ulasan ini untuk film yang mana. */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }
}
