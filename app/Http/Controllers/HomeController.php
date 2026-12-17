<?php

namespace App\Http\Controllers;

use App\Models\Book;

class HomeController extends Controller
{
    public function index()
    {
        $popular = Book::whereIn('title', ['Мастер и Маргарита','Маленький принц','Дюна','Гордость и предубеждение'])->get();
        return view('home', compact('popular'));
    }
}