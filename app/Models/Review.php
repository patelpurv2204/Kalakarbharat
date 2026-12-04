<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['campaign_id', 'brand_id', 'creator_id', 'rating', 'comment'];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function brand()
    {
        return $this->belongsTo(User::class, 'brand_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
