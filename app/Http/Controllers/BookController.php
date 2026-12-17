<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookController extends Controller
{
    public function show(Book $book)
    {
        return view('book.show', compact('book'));
    }
}