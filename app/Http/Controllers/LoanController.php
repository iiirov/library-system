<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function __construct(private LoanService $loans)
    {
    }

    public function index(Request $request): View
    {
        $loans = Loan::with(['user', 'book'])
            ->when(! Gate::allows('loans.view-all'), fn ($q) => $q->where('user_id', $request->user()->id))
            ->when($request->query('status') === 'overdue', fn ($q) => $q->overdue())
            ->when($request->query('status') === 'borrowed', fn ($q) => $q->active())
            ->when($request->query('status') === 'returned', fn ($q) => $q->where('status', 'returned'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans'));
    }

    public function create(): View
    {
        return view('loans.create', [
            'members' => User::where('role', 'member')->orderBy('name')->get(),
            'books' => Book::available()->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'days' => ['required', 'integer', 'between:1,60'],
        ]);

        try {
            $this->loans->issue(
                User::where('role', 'member')->findOrFail($data['user_id']),
                Book::findOrFail($data['book_id']),
                $request->user(),
                (int) $data['days'],
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('loans.index')->with('success', __('messages.loan_issued'));
    }

    public function returnBook(Loan $loan): RedirectResponse
    {
        try {
            $this->loans->returnLoan($loan);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('messages.book_returned'));
    }
}
