<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id', 'creator_id', 'title', 'description',
        'status', 'order', 'due_date',
        'delivery_url', 'delivery_notes', 'delivery_file', 'delivery_file_name', 'revision_notes',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * A milestone's submitted deliverables — the work attached to it.
     */
    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'milestone_id');
    }
}
