<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    protected $fillable = [
        'category_id', 'title', 'slug', 'description',
        'video_url', 'thumbnail_url', 'duration', 'views',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
