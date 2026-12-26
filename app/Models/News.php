<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'image',
        'author_id',
    ];

    protected $casts = [
        'author_id' => 'integer',
        'image' => 'string',
    ];
}