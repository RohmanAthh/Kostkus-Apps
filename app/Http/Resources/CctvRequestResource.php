<?php

namespace App\Http\Resources;

use App\Models\CctvRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin CctvRequest
 */
class CctvRequestResource extends JsonResource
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
            'incident_date' => $this->incident_date?->toDateString(),
            'time_range_start' => $this->time_range_start,
            'time_range_end' => $this->time_range_end,
            'camera_area' => $this->camera_area,
            'reason' => $this->reason,
            'status' => $this->status,
            'footage_url' => $this->activeFootageUrl(),
            'footage_expires_at' => $this->footage_expires_at?->toIso8601String(),
            'is_footage_expired' => $this->footage_expires_at !== null && now()->gt($this->footage_expires_at),
            'admin_notes' => $this->admin_notes,
            'processed_by' => $this->processed_by,
            'processed_at' => $this->processed_at?->toIso8601String(),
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
