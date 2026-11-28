<?php

namespace App\Http\Resources;

use App\Models\Complaint;
use App\Support\PrivateImageStorage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Complaint
 */
class ComplaintResource extends JsonResource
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
            'category' => $this->category,
            'title' => $this->title,
            'description' => $this->description,
            'photo_url' => PrivateImageStorage::signedUrl($this->photo_path),
            'status' => $this->status,
            'scheduled_at' => $this->scheduled_at?->toIso8601String(),
            'technician_notes' => $this->technician_notes,
            'resolution_photo_url' => PrivateImageStorage::signedUrl($this->resolution_photo_path),
            'resolved_at' => $this->resolved_at?->toIso8601String(),
            'handled_by' => $this->handled_by,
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
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
