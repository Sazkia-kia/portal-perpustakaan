<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{

    protected $fillable = [
        'title',
        'slug',
        'author',
        'publisher',
        'publication_year',
        'isbn',
        'category',
        'description',
        'cover_image',
        'stock',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'stock' => 'integer',
    ];

    public function scopeAvailable($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeUnavailable($query)
    {
        return $query->where('stock', 0);
    }
}