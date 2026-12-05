<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Business rules for lending, shared by the web UI, the REST API,
 * the SOAP service, the MCP server (through the API) and the Telegram bot.
 */
class LoanService
{
    public const MAX_ACTIVE_LOANS = 5;

    public function issue(User $member, Book $book, User $staff, int $days = 14): Loan
    {
        return DB::transaction(function () use ($member, $book, $staff, $days) {
            $book = Book::whereKey($book->id)->lockForUpdate()->firstOrFail();

            if ($book->available_copies < 1) {
                throw new DomainException(__('messages.no_copies'));
            }

            if (Loan::active()->where('user_id', $member->id)->count() >= self::MAX_ACTIVE_LOANS) {
                throw new DomainException(__('messages.max_loans', ['max' => self::MAX_ACTIVE_LOANS]));
            }

            $book->decrement('available_copies');

            return Loan::create([
                'user_id' => $member->id,
                'book_id' => $book->id,
                'issued_by' => $staff->id,
                'loaned_at' => today(),
                'due_at' => today()->addDays($days),
                'status' => 'borrowed',
            ]);
        });
    }

    public function returnLoan(Loan $loan): Loan
    {
        return DB::transaction(function () use ($loan) {
            $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

            if ($loan->status === 'returned') {
                throw new DomainException(__('messages.already_returned'));
            }

            $loan->update([
                'returned_at' => today(),
                'status' => 'returned',
                'fine_amount' => $loan->calculateFine(today()),
            ]);

            $loan->book()->increment('available_copies');

            return $loan->refresh();
        });
    }
}
