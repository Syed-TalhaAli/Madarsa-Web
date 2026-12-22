<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['title', 'body', 'is_featured', 'published_at'];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'date',
    ];
}