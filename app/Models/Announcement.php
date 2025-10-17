<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(AnnouncementImage::class)
                    ->orderBy('sort_order', 'asc');
    }

    public function files(): HasMany
    {
        return $this->hasMany(AnnouncementFile::class)
                    ->orderBy('sort_order', 'asc');
    }
}