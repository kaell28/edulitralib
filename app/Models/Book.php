<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id', 'title', 'author', 'publisher', 'year', 'gambar', 'description', 'stock', 'is_recommended'
    ];

    protected $casts = [
        'is_recommended' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function copies()
    {
        return $this->hasMany(BookCopy::class);
    }
}
