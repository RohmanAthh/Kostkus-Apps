<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class ResidentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'is_active' => $this->is_active,
            'must_change_password' => $this->must_change_password,
            'last_login_at' => $this->last_login_at?->toIso8601String(),
            'profile' => $this->whenLoaded('profile', fn (): ?array => $this->profile ? [
                'ktp_number' => $this->profile->ktp_number,
                'has_ktp_image' => $this->profile->ktp_image_path !== null,
                'emergency_contact_name' => $this->profile->emergency_contact_name,
                'emergency_contact_phone' => $this->profile->emergency_contact_phone,
                'data_consent_at' => $this->profile->data_consent_at?->toIso8601String(),
                'notes' => $this->profile->notes,
            ] : null),
            'active_lease' => $this->whenLoaded('activeLease', fn (): ?array => $this->activeLease ? (new LeaseResource($this->activeLease))->resolve() : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
