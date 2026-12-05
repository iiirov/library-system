<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $members = User::where('role', 'member')->orderBy('id')->get();
        $librarian = User::where('role', 'librarian')->first();
        $books = Book::orderBy('id')->get();

        foreach (range(0, 44) as $i) {
            $member = $members[$i % $members->count()];
            $book = $books[($i * 3) % $books->count()];

            $loanedAt = today()->subDays(90 - $i * 2);
            $dueAt = $loanedAt->copy()->addDays(14);

            if ($i < 32) {
                $returnAfter = 10 + $i % 9;               // 10..18 days, some late
                Loan::create([
                    'user_id' => $member->id,
                    'book_id' => $book->id,
                    'issued_by' => $librarian->id,
                    'loaned_at' => $loanedAt,
                    'due_at' => $dueAt,
                    'returned_at' => $loanedAt->copy()->addDays($returnAfter),
                    'fine_amount' => max(0, $returnAfter - 14) * Loan::FINE_PER_DAY,
                    'status' => 'returned',
                ]);
            } else {
                $book->decrement('available_copies');
                Loan::create([
                    'user_id' => $member->id,
                    'book_id' => $book->id,
                    'issued_by' => $librarian->id,
                    'loaned_at' => $loanedAt,
                    'due_at' => $dueAt,
                    'status' => 'borrowed',
                ]);
            }
        }
    }
}
