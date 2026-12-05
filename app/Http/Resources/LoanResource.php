<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'member' => $this->user?->only(['id', 'name', 'membership_number']),
            'book' => $this->book?->only(['id', 'title', 'isbn']),
            'loaned_at' => $this->loaned_at->toDateString(),
            'due_at' => $this->due_at->toDateString(),
            'returned_at' => $this->returned_at?->toDateString(),
            'fine_amount' => $this->fine_amount,
            'status' => $this->display_status,
        ];
    }
}
