<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\User;

class StatsService
{
    public function forStaff(): array
    {
        $months = collect(range(5, 0))->map(fn (int $i) => today()->startOfMonth()->subMonths($i));

        return [
            'cards' => [
                'total_titles' => Book::count(),
                'total_copies' => (int) Book::sum('total_copies'),
                'members' => User::where('role', 'member')->count(),
                'active_loans' => Loan::active()->count(),
                'overdue_loans' => Loan::overdue()->count(),
                'fines_collected' => number_format((float) Loan::sum('fine_amount'), 2),
            ],
            'loansPerMonth' => [
                'labels' => $months->map(fn ($m) => $m->format('M Y'))->all(),
                'data' => $months->map(fn ($m) => Loan::whereBetween('loaned_at', [$m, $m->copy()->endOfMonth()])->count())->all(),
            ],
            'booksPerCategory' => [
                'labels' => Category::orderBy('name')->pluck('name')->all(),
                'data' => Category::withCount('books')->orderBy('name')->pluck('books_count')->all(),
            ],
            'loanStatus' => [
                'borrowed' => Loan::active()->whereDate('due_at', '>=', today())->count(),
                'overdue' => Loan::overdue()->count(),
                'returned' => Loan::where('status', 'returned')->count(),
            ],
            'recentLoans' => Loan::with(['user', 'book'])->latest()->limit(5)->get(),
        ];
    }

    public function forMember(User $user): array
    {
        $loans = Loan::where('user_id', $user->id);

        return [
            'cards' => [
                'my_active_loans' => (clone $loans)->active()->count(),
                'my_overdue' => (clone $loans)->overdue()->count(),
                'my_history' => (clone $loans)->where('status', 'returned')->count(),
                'my_fines' => number_format((float) (clone $loans)->sum('fine_amount'), 2),
            ],
            'loanStatus' => [
                'borrowed' => (clone $loans)->active()->whereDate('due_at', '>=', today())->count(),
                'overdue' => (clone $loans)->overdue()->count(),
                'returned' => (clone $loans)->where('status', 'returned')->count(),
            ],
            'recentLoans' => Loan::with('book')->where('user_id', $user->id)->latest()->limit(5)->get(),
        ];
    }
}
