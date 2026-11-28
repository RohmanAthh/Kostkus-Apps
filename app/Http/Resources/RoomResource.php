<?php

namespace App\Http\Resources;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Room
 */
class RoomResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_number' => $this->room_number,
            'floor' => $this->floor,
            'type' => $this->type,
            'monthly_price' => $this->monthly_price,
            'facilities' => $this->facilities,
            'status' => $this->status,
            'active_lease' => $this->whenLoaded('activeLease', function (): ?array {
                if ($this->activeLease === null) {
                    return null;
                }

                return [
                    'id' => $this->activeLease->id,
                    'start_date' => $this->activeLease->start_date?->toDateString(),
                    'monthly_price' => $this->activeLease->monthly_price,
                    'billing_day' => $this->activeLease->billing_day,
                    'resident' => $this->activeLease->relationLoaded('user') && $this->activeLease->user ? [
                        'id' => $this->activeLease->user->id,
                        'name' => $this->activeLease->user->name,
                        'phone' => $this->activeLease->user->phone,
                    ] : null,
                ];
            }),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
