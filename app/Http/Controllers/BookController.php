<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return response()->json(Book::all());
    }

    public function store(Request $request)
    {
        $book = Book::create($request->all());
        return response()->json($book);
    }

    public function show($id)
    {
        return response()->json(Book::findOrFail($id));
    }
}
