<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = ['campaign_id'];

    public function participants()
    {
        return $this->belongsToMany(User::class, 'conversation_participants');
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->latest();
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function getOtherParticipant(User $user)
    {
        return $this->participants->where('id', '!=', $user->id)->first();
    }

    public function getLastMessageAttribute()
    {
        return $this->messages()->latest()->first();
    }
}
