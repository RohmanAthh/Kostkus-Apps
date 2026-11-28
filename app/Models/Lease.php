<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'room_id',
    'start_date',
    'end_date',
    'monthly_price',
    'billing_day',
    'deposit_amount',
    'deposit_paid_at',
    'deposit_returned_amount',
    'deposit_deduction_notes',
    'status',
    'notes',
])]
class Lease extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'monthly_price' => 'integer',
            'billing_day' => 'integer',
            'deposit_amount' => 'integer',
            'deposit_paid_at' => 'datetime',
            'deposit_returned_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
