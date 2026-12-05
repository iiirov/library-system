<?php

namespace App\Services;

use App\Models\Book;

/**
 * Operations exposed through the SOAP endpoint (POST /soap/library).
 * Read-only catalogue access for legacy / enterprise clients.
 */
class LibrarySoapService
{
    /** @return array<int, array<string, mixed>> */
    public function searchBooks(string $query): array
    {
        return Book::with(['authors', 'category'])
            ->search($query)
            ->orderBy('title')
            ->limit(20)
            ->get()
            ->map(fn (Book $b) => [
                'isbn' => $b->isbn,
                'title' => $b->title,
                'category' => $b->category->name,
                'authors' => $b->authors->pluck('name')->implode(', '),
                'available' => $b->available_copies,
            ])->all();
    }

    /** @return array<string, mixed> */
    public function getBookAvailability(string $isbn): array
    {
        $book = Book::where('isbn', $isbn)->first();

        if (! $book) {
            throw new \SoapFault('Client', 'Book not found');
        }

        return [
            'isbn' => $book->isbn,
            'title' => $book->title,
            'total' => $book->total_copies,
            'available' => $book->available_copies,
        ];
    }
}
