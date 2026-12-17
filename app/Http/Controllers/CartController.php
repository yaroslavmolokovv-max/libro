<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\CartItem;
use App\Models\Reservation;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = auth()->user()->cartItems()->with('book')->get();
        return view('cart', compact('items'));
    }

    public function store(Request $request, Book $book)
    {
        CartItem::firstOrCreate(['user_id' => auth()->id(), 'book_id' => $book->id]);
        return back()->with('success', 'Книга добавлена в корзину');
    }

    public function destroy(CartItem $item)
    {
        $item->delete();
        return back();
    }

    public function checkout()
    {
        $items = auth()->user()->cartItems()->with('book')->get();
        foreach ($items as $it) {
            Reservation::create([
                'order_number' => Reservation::generateOrderNumber(),
                'user_id' => auth()->id(),
                'book_id' => $it->book_id,
                'status' => 'new',
                'reserved_at' => now(),
            ]);
            if ($it->book->available_copies > 0) {
                $it->book->decrement('available_copies');
            }
        }
        $items->each->delete();
        return redirect()->route('account.reservations')->with('success','Бронь оформлена');
    }
}