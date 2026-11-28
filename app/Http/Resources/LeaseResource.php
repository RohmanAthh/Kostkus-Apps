<?php

namespace App\Http\Resources;

use App\Models\Lease;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Lease
 */
class LeaseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'room_id' => $this->room_id,
            'start_date' => $this->start_date?->toDateString(),
            'end_date' => $this->end_date?->toDateString(),
            'monthly_price' => $this->monthly_price,
            'billing_day' => $this->billing_day,
            'deposit_amount' => $this->deposit_amount,
            'deposit_paid_at' => $this->deposit_paid_at?->toIso8601String(),
            'deposit_returned_amount' => $this->deposit_returned_amount,
            'deposit_deduction_notes' => $this->deposit_deduction_notes,
            'status' => $this->status,
            'notes' => $this->notes,
            'room' => $this->whenLoaded('room', fn (): ?array => $this->room ? [
                'id' => $this->room->id,
                'room_number' => $this->room->room_number,
                'floor' => $this->room->floor,
                'type' => $this->room->type,
            ] : null),
            'resident' => $this->whenLoaded('user', fn (): ?array => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'phone' => $this->user->phone,
            ] : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
