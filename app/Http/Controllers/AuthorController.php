<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(Request $request): View
    {
        $authors = Author::withCount('books')
            ->when($request->query('q'), fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('authors.index', compact('authors'));
    }

    public function create(): View
    {
        return view('authors.form', ['author' => new Author()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Author::create($this->validated($request));

        return redirect()->route('authors.index')->with('success', __('messages.saved'));
    }

    public function edit(Author $author): View
    {
        return view('authors.form', compact('author'));
    }

    public function update(Request $request, Author $author): RedirectResponse
    {
        $author->update($this->validated($request));

        return redirect()->route('authors.index')->with('success', __('messages.saved'));
    }

    public function destroy(Author $author): RedirectResponse
    {
        $author->delete();

        return redirect()->route('authors.index')->with('success', __('messages.deleted'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nationality' => ['nullable', 'string', 'max:80'],
            'biography' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
