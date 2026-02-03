<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Resources\BookResource;

class BookController extends Controller
{
    public function index()
    {
        return BookResource::collection(
            Book::with('author')->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'published_year' => 'required|integer|min:1500|max:' . date('Y'),
            'author_id'      => 'required|exists:authors,id',
        ]);

        $book = Book::create($validated);

        return new BookResource($book->load('author'));
    }

    public function show(Book $book)
    {
        return new BookResource($book->load('author'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'published_year' => 'required|integer|min:1500|max:' . date('Y'),
            'author_id'      => 'required|exists:authors,id',
        ]);

        $book->update($validated);

        return new BookResource($book->load('author'));
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json([
            'message' => 'Book deleted successfully',
        ]);
    }
}
