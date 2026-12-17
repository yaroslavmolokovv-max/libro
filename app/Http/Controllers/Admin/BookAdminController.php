<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookAdminController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $genre = $request->query('genre');
        $books = Book::query()
            ->when($q, fn($w) => $w->where(fn($s) => $s->where('title','like',"%$q%")->orWhere('author','like',"%$q%")->orWhere('isbn','like',"%$q%")))
            ->when($genre, fn($w) => $w->where('genre',$genre))
            ->paginate(6);
        $allGenres = Book::distinct()->pluck('genre')->filter();
        return view('admin.books', compact('books','allGenres','q','genre'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required', 'author' => 'required', 'isbn' => 'nullable',
            'year' => 'nullable|integer', 'genre' => 'required',
            'description' => 'nullable', 'total_copies' => 'required|integer|min:0',
        ]);
        $data['cover_class'] = 'cover-default';
        $data['available_copies'] = $data['total_copies'];
        Book::create($data);
        return back()->with('success','Книга добавлена');
    }

    public function update(Request $request, Book $book)
    {
        $book->update($request->validate([
            'title'=>'required','author'=>'required','genre'=>'required',
            'total_copies'=>'required|integer|min:0',
        ]));
        return back()->with('success','Книга обновлена');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back()->with('success','Книга удалена');
    }
}