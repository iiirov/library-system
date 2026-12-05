<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LoanResource;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Services\LoanService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class LoanController extends Controller
{
    public function __construct(private LoanService $loans)
    {
    }

    /** Staff see every loan; members only see their own. */
    public function index(Request $request): AnonymousResourceCollection
    {
        $loans = Loan::with(['user', 'book'])
            ->when(! Gate::allows('loans.view-all'), fn ($q) => $q->where('user_id', $request->user()->id))
            ->when($request->query('status') === 'overdue', fn ($q) => $q->overdue())
            ->when($request->query('status') === 'borrowed', fn ($q) => $q->active())
            ->latest('id')
            ->paginate(15);

        return LoanResource::collection($loans);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'days' => ['nullable', 'integer', 'between:1,60'],
        ]);

        try {
            $loan = $this->loans->issue(
                User::where('role', 'member')->findOrFail($data['user_id']),
                Book::findOrFail($data['book_id']),
                $request->user(),
                (int) ($data['days'] ?? 14),
            );
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return (new LoanResource($loan->load(['user', 'book'])))->response()->setStatusCode(201);
    }

    public function returnLoan(Loan $loan): JsonResponse
    {
        try {
            $loan = $this->loans->returnLoan($loan);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return (new LoanResource($loan->load(['user', 'book'])))->response();
    }
}
