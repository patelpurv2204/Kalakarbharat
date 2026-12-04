<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id', 'creator_id', 'brand_id', 'amount', 'fee', 'net',
        'status', 'paid_at',
        'razorpay_order_id', 'razorpay_payment_id', 'razorpay_signature',
        'released_at', 'release_requested_at', 'released_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee' => 'decimal:2',
        'net' => 'decimal:2',
        'paid_at' => 'datetime',
        'released_at' => 'datetime',
        'release_requested_at' => 'datetime',
    ];

    /**
     * Money held by the platform that the brand has signed off on, waiting
     * for an admin to release it to the creator.
     */
    public function isAwaitingRelease(): bool
    {
        return $this->status === 'escrow' && $this->release_requested_at !== null;
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function brand()
    {
        return $this->belongsTo(User::class, 'brand_id');
    }

    public function releasedBy()
    {
        return $this->belongsTo(User::class, 'released_by');
    }
}
