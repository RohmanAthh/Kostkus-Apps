<?php

namespace App\Http\Resources;

use App\Models\RoomInventory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin RoomInventory
 */
class RoomInventoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_id' => $this->room_id,
            'item_name' => $this->item_name,
            'brand_or_code' => $this->brand_or_code,
            'quantity' => $this->quantity,
            'condition' => $this->condition,
            'last_checked_at' => $this->last_checked_at?->toDateString(),
            'notes' => $this->notes,
            'logs' => $this->whenLoaded('logs', fn () => $this->logs->map(fn ($log): array => [
                'id' => $log->id,
                'complaint_id' => $log->complaint_id,
                'action' => $log->action,
                'description' => $log->description,
                'cost' => $log->cost,
                'performed_by' => $log->performed_by,
                'created_at' => $log->created_at?->toIso8601String(),
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
