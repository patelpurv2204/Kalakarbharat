<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'craft', 'level', 'avatar',
        'kaam_count', 'rating', 'avatar_color_1', 'avatar_color_2',
        'bio', 'location', 'company_name', 'company_stage', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'rating' => 'float',
        'is_active' => 'boolean',
    ];

    // --- Relationships ---
    public function createdCampaigns()
    {
        return $this->hasMany(Campaign::class, 'brand_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'creator_id');
    }

    public function earnedPayments()
    {
        return $this->hasMany(Payment::class, 'creator_id');
    }

    public function spentPayments()
    {
        return $this->hasMany(Payment::class, 'brand_id');
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class, 'creator_id');
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants');
    }

    // --- Helpers ---
    public function isCreator(): bool
    {
        return $this->role === 'creator';
    }

    public function isBrand(): bool
    {
        return $this->role === 'brand';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getAvatarInitial(): string
    {
        return strtoupper(substr($this->name, 0, 1));
    }
}
