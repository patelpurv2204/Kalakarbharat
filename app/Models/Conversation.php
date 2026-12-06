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

    /**
     * The newest message only, so an inbox list does not load every thread.
     */
    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function otherParticipant(User $user): ?User
    {
        return $this->participants->firstWhere('id', '!=', $user->id);
    }

    public function hasParticipant(?User $user): bool
    {
        if (! $user || ! $user->id) {
            return false;
        }

        if ($this->relationLoaded('participants')) {
            return $this->participants->contains('id', $user->id);
        }

        return $this->participants()->where('users.id', $user->id)->exists();
    }

    /**
     * Messages the other side sent that this user has not opened yet.
     */
    public function unreadCountFor(User $user): int
    {
        return (int) $this->messages()
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->count();
    }

    public function markReadFor(User $user): void
    {
        $this->messages()
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    /**
     * Find or open the one conversation between two people on a kaam, so an
     * accepted application can start a thread without creating duplicates.
     */
    public static function between(int $userA, int $userB, ?int $campaignId = null): self
    {
        $conversation = static::query()
            ->where('campaign_id', $campaignId)
            ->whereHas('participants', fn ($query) => $query->where('users.id', $userA))
            ->whereHas('participants', fn ($query) => $query->where('users.id', $userB))
            ->first();

        if ($conversation) {
            return $conversation;
        }

        $conversation = static::create(['campaign_id' => $campaignId]);
        $conversation->participants()->attach(array_values(array_unique([$userA, $userB])));

        return $conversation;
    }
}
