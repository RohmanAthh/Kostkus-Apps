<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'lease_id',
    'user_id',
    'room_id',
    'invoice_number',
    'billing_month',
    'billing_year',
    'amount',
    'due_date',
    'payment_method',
    'paid_at',
    'notes',
])]
class Payment extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'billing_month' => 'integer',
            'billing_year' => 'integer',
            'amount' => 'integer',
            'late_fee' => 'integer',
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public static function formatInvoiceNumber(int $id, int $year, int $month): string
    {
        return sprintf('INV-%04d%02d-%06d', $year, $month, $id);
    }

    public function totalAmount(): int
    {
        return (int) $this->amount + (int) $this->late_fee;
    }

    public function isOverdue(): bool
    {
        return in_array($this->status, ['belum_dibayar', 'ditolak'], true)
            && $this->due_date !== null
            && $this->due_date->lt(today());
    }

    public function lease(): BelongsTo
    {
        return $this->belongsTo(Lease::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function proofs(): HasMany
    {
        return $this->hasMany(PaymentProof::class)->latest();
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
