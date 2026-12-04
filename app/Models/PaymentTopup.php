<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTopup extends Model
{
    protected $fillable = [
        'campaign_id', 'brand_id', 'application_id', 'amount', 'fee', 'net',
        'status', 'razorpay_order_id', 'razorpay_payment_id', 'razorpay_signature',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee' => 'decimal:2',
        'net' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function brand()
    {
        return $this->belongsTo(User::class, 'brand_id');
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
