<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayoutRequest extends Model
{
    use HasFactory;

    /** Creators cannot withdraw less than this. */
    public const MIN_AMOUNT = 1000;

    protected $fillable = [
        'user_id', 'amount', 'tds_amount', 'net_amount', 'status', 'note',
        'payout_details', 'admin_note', 'reference', 'processed_by', 'processed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'tds_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    /**
     * The creator's current full destination, so finance can transfer the
     * money. The snapshot on the request is masked, so it is only a fallback.
     */
    public function destinationForAdmin(): ?string
    {
        return $this->user?->payoutDetailsFull() ?: $this->payout_details;
    }

    /**
     * Field-by-field destination for admin payout tables. Uses the creator's
     * current saved details, falling back to the masked snapshot taken when
     * the withdrawal was requested.
     */
    public function destinationFieldsForAdmin(): array
    {
        $fields = $this->user?->payoutDetailFields() ?? [];

        if ($fields) {
            return $fields;
        }

        return $this->payout_details ? ['Requested with' => $this->payout_details] : [];
    }

    /**
     * What actually reached the creator's bank after TDS.
     */
    public function paidNet(): float
    {
        return round((float) ($this->net_amount ?? $this->amount), 2);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Money that has left the creator's available balance: already paid out
     * plus anything queued or approved and therefore reserved.
     */
    public static function reservedFor(int $userId): float
    {
        return round((float) static::where('user_id', $userId)
            ->whereIn('status', ['pending', 'approved', 'paid'])
            ->sum('amount'), 2);
    }

    public function statusLabel(): string
    {
        return ucfirst($this->status);
    }

    /**
     * A request that still holds money out of the creator's balance.
     */
    public function isOpen(): bool
    {
        return in_array($this->status, ['pending', 'approved'], true);
    }

    /**
     * Badge colour used across the creator and admin payout screens.
     */
    public function statusBadge(): string
    {
        return match ($this->status) {
            'paid' => 'success',
            'rejected' => 'danger',
            'approved' => 'violet',
            default => 'warning',
        };
    }
}
