<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // GET /api/books - Retrieve all books
    public function index()
    {
        return Book::all();
    }

    // POST /api/books - Create a new book
    public function store(Request $request)
    {
        $book = Book::create($request->all());
        return response()->json($book, 201);
    }

    // GET /api/books/{id} - Retrieve a specific book by ID
    public function show($id)
    {
        return Book::findOrFail($id);
    }

    // PUT /api/books/{id} - Update a specific book by ID
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $book->update($request->all());
        return response()->json($book, 200);
    }

    // DELETE /api/books/{id} - Delete a specific book by ID
    public function destroy($id)
    {
        Book::destroy($id);
        return response()->json(null, 204);
    }
}
