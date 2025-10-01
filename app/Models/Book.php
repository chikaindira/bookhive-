<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'category_id',
        'stock',
        'description'
    ];

    /**
     * Get the category that owns the book.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the borrowings for the book.
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Check if book is available for borrowing
     */
    public function isAvailable()
    {
        $borrowed = $this->borrowings()->where('status', 'dipinjam')->count();
        return $this->stock > $borrowed;
    }
}
