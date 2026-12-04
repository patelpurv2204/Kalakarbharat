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
        'user_id', 'amount', 'status', 'note', 'admin_note', 'processed_by', 'processed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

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
}
