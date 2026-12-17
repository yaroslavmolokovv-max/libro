<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'user_id', 'book_id', 'status',
        'reserved_at', 'issued_at', 'returned_at',
    ];

    protected $casts = [
        'reserved_at' => 'date',
        'issued_at'   => 'date',
        'returned_at' => 'date',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function book() { return $this->belongsTo(Book::class); }

    public static function generateOrderNumber(): string
    {
        $last = self::orderBy('id', 'desc')->first();
        $num  = $last ? intval(substr($last->order_number, 3)) + 1 : 1001;
        return '#LB-' . $num;
    }

    // Точные цвета бейджей как на скринах
    public function getStatusLabel(): string
    {
        return match ($this->status) {
            'new'        => 'Новая',
            'processing' => 'В обработке',
            'issued'     => 'Выдана',
            'returned'   => 'Возвращена',
            'cancelled'  => 'Отменена',
            default      => $this->status,
        };
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'new'        => 'status-new',      
            'processing' => 'status-processing',
            'issued'     => 'status-issued', 
            'returned'   => 'status-returned', 
            'cancelled'  => 'status-cancelled',
            default      => 'bg-secondary',
        };
    }
}