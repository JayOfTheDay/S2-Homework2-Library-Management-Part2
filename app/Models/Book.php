<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    public const CATEGORIES = [
        'Computer Science',
        'Engineering',
        'Mathematics',
        'Khmer Literature',
        'English',
    ];

    protected $primaryKey = 'book_id';

    protected $fillable = [
        'isbn',
        'title',
        'author',
        'category',
        'published_year',
        'copies_available',
        'shelf',
    ];

    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'copies_available' => 'integer',
        ];
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'book_id', 'book_id');
    }
}
