<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminEventImage extends Model
{
    protected $table = 'admin_event_images';

    protected $fillable = [
        'admin_event_id',
        'path', // <<— 'image_path' emas, aynan 'path'
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(AdminEvent::class, 'admin_event_id');
    }
}
