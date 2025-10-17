<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyNews extends Model
{
    protected $table = 'daily_news';

    protected $fillable = [
        'title',
        'content',
        'icon',
        'tags',
        'image_path',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
