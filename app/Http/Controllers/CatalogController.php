<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $genres = $request->query('genres', []);
        $yearMax = $request->query('year', 2025);
        $onlyAvailable = $request->boolean('available');

        $books = Book::query()
            ->when($q, fn($w) => $w->where(fn($s) => $s->where('title','like',"%$q%")->orWhere('author','like',"%$q%")->orWhere('isbn','like',"%$q%")))
            ->when($genres, fn($w) => $w->whereIn('genre', (array)$genres))
            ->where('year', '<=', $yearMax)
            ->when($onlyAvailable, fn($w) => $w->where('available_copies','>',0))
            ->orderByDesc('id')
            ->paginate(6);

        $allGenres = Book::distinct()->pluck('genre')->filter()->values();
        return view('catalog', compact('books','allGenres','q','genres','yearMax','onlyAvailable'));
    }
}