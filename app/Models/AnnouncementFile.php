<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnouncementFile extends Model
{
    use HasFactory;

    protected $table = 'announcement_files';
    protected $fillable = ['announcement_id', 'path', 'original_name', 'mime_type', 'sort_order'];

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class);
    }
}