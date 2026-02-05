<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'api_id',
        'title',
        'slug',
        'description',
        'short_description',
        'price',
        'thumbnail',
        'cover_image',
        'game_url',
        'genre',
        'platform',
        'publisher',
        'developer',
        'category_id',
        'release_date'
    ];

    protected $casts = [
        'release_date' => 'datetime',
        'price' => 'decimal:2',
        'api_id' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->comments()->avg('rating') ?? 0;
    }
}
