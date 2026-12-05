<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $books = Book::with(['authors', 'category'])
            ->search($request->query('q'))
            ->when($request->query('category'), fn ($q, $id) => $q->where('category_id', $id))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Book $book): View
    {
        return view('books.show', ['book' => $book->load(['authors', 'category'])]);
    }

    public function create(): View
    {
        return view('books.form', [
            'book' => new Book(['total_copies' => 1]),
            'categories' => Category::orderBy('name')->get(),
            'authors' => Author::orderBy('name')->get(),
        ]);
    }

    public function store(BookRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $book = Book::create(collect($data)->except('author_ids')->all() + [
            'available_copies' => $data['total_copies'],
        ]);
        $book->authors()->sync($data['author_ids']);

        return redirect()->route('books.show', $book)->with('success', __('messages.saved'));
    }

    public function edit(Book $book): View
    {
        return view('books.form', [
            'book' => $book->load('authors'),
            'categories' => Category::orderBy('name')->get(),
            'authors' => Author::orderBy('name')->get(),
        ]);
    }

    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        $data = $request->validated();
        $borrowed = $book->total_copies - $book->available_copies;

        if ($data['total_copies'] < $borrowed) {
            throw ValidationException::withMessages([
                'total_copies' => __('messages.cannot_reduce_copies', ['count' => $borrowed]),
            ]);
        }

        $book->update(collect($data)->except('author_ids')->all() + [
            'available_copies' => $data['total_copies'] - $borrowed,
        ]);
        $book->authors()->sync($data['author_ids']);

        return redirect()->route('books.show', $book)->with('success', __('messages.saved'));
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->loans()->exists()) {
            return back()->with('error', __('messages.cannot_delete_book'));
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', __('messages.deleted'));
    }
}
