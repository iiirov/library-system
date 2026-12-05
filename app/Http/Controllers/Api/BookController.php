<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $books = Book::with(['authors', 'category'])
            ->search($request->query('q'))
            ->when($request->boolean('available'), fn ($q) => $q->available())
            ->orderBy('title')
            ->paginate(min((int) $request->query('per_page', 15), 50));

        return BookResource::collection($books);
    }

    public function show(Book $book): BookResource
    {
        return new BookResource($book->load(['authors', 'category']));
    }
}
