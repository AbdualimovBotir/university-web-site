<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminEvent extends Model
{
    protected $fillable = [
        'title',
        'date',
        'location',
        'description',
        'image_path',
        'is_published'
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_published' => 'boolean',
    ];
}
?>