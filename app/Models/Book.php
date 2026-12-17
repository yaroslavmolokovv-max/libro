<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'genre', 'isbn', 'year',
        'description', 'cover_class', 'total_copies', 'available_copies',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->cover_path ? asset('storage/' . $this->cover_path) : asset('images/default-cover.png');
    }
}