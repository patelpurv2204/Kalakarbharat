<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id', 'creator_id', 'status', 'expired_at', 'cover_letter', 'proposed_budget',
    ];

    protected $casts = [
        'proposed_budget' => 'decimal:2',
        'expired_at' => 'datetime',
    ];

    /**
     * The brand did not answer within the claim window, so the kaam reopened.
     */
    public function isExpired(): bool
    {
        return $this->expired_at !== null;
    }

    /**
     * Label used in the UI: Expired beats the underlying pending status.
     */
    public function statusLabel(): string
    {
        return $this->isExpired() ? 'expired' : $this->status;
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
