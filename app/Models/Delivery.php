<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'campaign_id', 'creator_id', 'milestone_id',
        'file_path', 'file_name', 'mime_type', 'file_size',
        'note', 'status', 'seen_at',
    ];

    protected $casts = [
        'seen_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function milestone()
    {
        return $this->belongsTo(Milestone::class);
    }

    public function sizeHuman(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1).' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 0).' KB';
        }

        return $bytes.' B';
    }
}
