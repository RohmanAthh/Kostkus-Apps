<?php

namespace App\Http\Resources;

use App\Models\Expense;
use App\Support\PrivateImageStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Expense
 */
class ExpenseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'amount' => $this->amount,
            'spent_at' => $this->spent_at?->toDateString(),
            'description' => $this->description,
            'receipt_url' => PrivateImageStorage::signedUrl($this->receipt_path),
            'created_by' => $this->created_by,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
