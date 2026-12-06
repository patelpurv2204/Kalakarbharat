<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'from_user_id', 'type', 'title', 'body',
        'icon', 'link', 'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    // --- Relationships ---

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    // --- Scopes ---

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('created_at');
    }

    // --- Helpers ---

    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }

    /**
     * Quick helper to create and return a notification
     */
    public static function createFor(
        int $userId,
        string $type,
        string $title,
        ?string $body = null,
        ?string $icon = null,
        ?string $link = null,
        ?int $fromUserId = null
    ): ?static {
        // Each person chooses in-app vs email per event type.
        $inApp = NotificationPreference::allows($userId, $type, 'in_app');
        $byEmail = NotificationPreference::allows($userId, $type, 'email');

        $notification = null;

        if ($inApp) {
            $notification = static::create([
                'user_id' => $userId,
                'from_user_id' => $fromUserId,
                'type' => $type,
                'title' => $title,
                'body' => $body,
                'icon' => $icon,
                'link' => $link,
            ]);
        }

        // Everyone who has not muted this event also gets an email, so someone
        // who is not logged in still hears about applications, approvals and
        // money.
        if ($byEmail) {
            \App\Support\Mailer::notify(
                \App\Models\User::find($userId),
                $title,
                $body,
                $link
            );
        }

        return $notification;
    }
}
