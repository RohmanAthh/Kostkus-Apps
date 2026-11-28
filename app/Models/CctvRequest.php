<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'room_id',
    'incident_date',
    'time_range_start',
    'time_range_end',
    'camera_area',
    'reason',
])]
class CctvRequest extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'footage_expires_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function activeFootageUrl(): ?string
    {
        if ($this->footage_url === null) {
            return null;
        }

        if ($this->footage_expires_at !== null && now()->gt($this->footage_expires_at)) {
            return null;
        }

        return $this->footage_url;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
