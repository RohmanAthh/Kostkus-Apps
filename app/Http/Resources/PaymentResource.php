<?php

namespace App\Http\Resources;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Payment
 */
class PaymentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'lease_id' => $this->lease_id,
            'user_id' => $this->user_id,
            'room_id' => $this->room_id,
            'invoice_number' => $this->invoice_number,
            'billing_month' => $this->billing_month,
            'billing_year' => $this->billing_year,
            'amount' => $this->amount,
            'late_fee' => $this->late_fee,
            'total' => $this->totalAmount(),
            'due_date' => $this->due_date?->toDateString(),
            'is_overdue' => $this->isOverdue(),
            'payment_method' => $this->payment_method,
            'paid_at' => $this->paid_at?->toIso8601String(),
            'status' => $this->status,
            'verified_by' => $this->verified_by,
            'verified_at' => $this->verified_at?->toIso8601String(),
            'notes' => $this->notes,
            'room' => $this->whenLoaded('room', fn (): ?array => $this->room ? [
                'id' => $this->room->id,
                'room_number' => $this->room->room_number,
                'floor' => $this->room->floor,
            ] : null),
            'resident' => $this->whenLoaded('user', fn (): ?array => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'phone' => $this->user->phone,
            ] : null),
            'proofs' => PaymentProofResource::collection($this->whenLoaded('proofs')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
