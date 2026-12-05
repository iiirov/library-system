<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    public const FINE_PER_DAY = 1.00;

    protected $fillable = [
        'user_id', 'book_id', 'issued_by', 'loaned_at', 'due_at',
        'returned_at', 'fine_amount', 'status',
    ];

    protected function casts(): array
    {
        return [
            'loaned_at' => 'date',
            'due_at' => 'date',
            'returned_at' => 'date',
            'fine_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'borrowed');
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', 'borrowed')->whereDate('due_at', '<', today());
    }

    /** One of: borrowed, overdue, returned (used for badges and translation keys). */
    public function getDisplayStatusAttribute(): string
    {
        if ($this->status === 'returned') {
            return 'returned';
        }

        return $this->due_at->lt(today()) ? 'overdue' : 'borrowed';
    }

    public function calculateFine(Carbon $on): float
    {
        $lateDays = (int) max(0, $this->due_at->diffInDays($on, false));

        return $lateDays * self::FINE_PER_DAY;
    }
}
