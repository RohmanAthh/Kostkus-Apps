<?php

namespace App\Http\Resources;

use App\Models\Package;
use App\Support\PrivateImageStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Package
 */
class PackageResource extends JsonResource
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
            'courier_name' => $this->courier_name,
            'tracking_number' => $this->tracking_number,
            'photo_url' => PrivateImageStorage::signedUrl($this->photo_path),
            'notes' => $this->notes,
            'status' => $this->status,
            'received_by' => $this->received_by,
            'received_at' => $this->received_at?->toIso8601String(),
            'picked_up_at' => $this->picked_up_at?->toIso8601String(),
            'picked_up_by_name' => $this->picked_up_by_name,
            'handed_over_by' => $this->handed_over_by,
            'room' => $this->whenLoaded('room', fn (): ?array => $this->room ? [
                'id' => $this->room->id,
                'room_number' => $this->room->room_number,
            ] : null),
            'resident' => $this->whenLoaded('user', fn (): ?array => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ] : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
