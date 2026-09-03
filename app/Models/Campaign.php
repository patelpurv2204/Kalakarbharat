<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id', 'title', 'description', 'craft', 'budget',
        'deadline', 'status', 'applicants_count', 'tags', 'deliverables',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'deadline' => 'date',
        'tags' => 'array',
        'deliverables' => 'array',
    ];

    public function brand()
    {
        return $this->belongsTo(User::class, 'brand_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class);
    }
}
