<?php

namespace App\Models;

use App\Events\NotificationCreated;
use App\Support\Mailer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    /** Repeat events inside this window collapse into one notification. */
    public const GROUP_WINDOW_SECONDS = 60;

    protected $fillable = [
        'user_id', 'from_user_id', 'type', 'title', 'body',
        'icon', 'link', 'is_read', 'data', 'group_key',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array',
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

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    public function scopeRecently($query)
    {
        return $query->where('created_at', '>=', now()->subDays(7));
    }

    /**
     * Everything newer than a known id, for catch-up after a dropped socket.
     */
    public function scopeAfterId($query, int $id)
    {
        return $query->where('id', '>', $id);
    }

    // --- Helpers ---

    public function markAsRead(): void
    {
        if (! $this->is_read) {
            $this->update(['is_read' => true]);
        }
    }

    /**
     * Quick helper to create and return a notification.
     *
     * Repeated identical events (several messages from the same person, a run
     * of webhook failures) collapse into the newest row for GROUP_WINDOW_SECONDS.
     */
    public static function createFor(
        int $userId,
        string $type,
        string $title,
        ?string $body = null,
        ?string $icon = null,
        ?string $link = null,
        ?int $fromUserId = null,
        ?string $groupKey = null,
        array $data = [],
    ): ?static {
        // Each person chooses in-app vs email per event type.
        $inApp = NotificationPreference::allows($userId, $type, 'in_app');
        $byEmail = NotificationPreference::allows($userId, $type, 'email');

        $groupKey = mb_substr($groupKey ?? implode('|', [$type, $fromUserId ?? 0, $link ?? '', $title]), 0, 191);

        if (! array_key_exists('permission', $data)) {
            unset($data['permission']);
        }

        $notification = null;

        if ($inApp) {
            $notification = static::where('user_id', $userId)
                ->where('group_key', $groupKey)
                ->where('created_at', '>=', now()->subSeconds(self::GROUP_WINDOW_SECONDS))
                ->latest('id')
                ->first();

            if ($notification) {
                // Refresh the same alert instead of stacking duplicates.
                $notification->update([
                    'title' => $title,
                    'body' => $body,
                    'icon' => $icon,
                    'link' => $link,
                    'is_read' => false,
                    'data' => $data ?: null,
                ]);
            } else {
                $notification = static::create([
                    'user_id' => $userId,
                    'from_user_id' => $fromUserId,
                    'type' => $type,
                    'title' => $title,
                    'body' => $body,
                    'icon' => $icon,
                    'link' => $link,
                    'group_key' => $groupKey,
                    'data' => $data ?: null,
                ]);
            }

            $notification->setRelation('user', User::find($userId));

            NotificationCreated::dispatch(
                $notification,
                static::forUser($userId)->unread()->count()
            );
        }

        // Everyone who has not muted this event also gets an email, so someone
        // who is not logged in still hears about applications, approvals and
        // money.
        if ($byEmail) {
            Mailer::notify(
                User::find($userId),
                $title,
                $body,
                $link
            );
        }

        return $notification;
    }

    /**
     * Tell every active admin whose admin.can permission covers this section.
     *
     * Each admin gets their own row (history and preferences are per person)
     * while the broadcast also reaches the shared permission channel.
     */
    public static function notifyAdmins(
        string $permission,
        string $type,
        string $title,
        ?string $body = null,
        ?string $icon = null,
        ?string $link = null,
        ?int $fromUserId = null,
        ?string $groupKey = null,
    ): void {
        $admins = User::where('role', 'admin')
            ->where('is_active', true)
            ->get()
            ->filter(fn (User $admin) => $admin->canAdmin($permission));

        foreach ($admins as $admin) {
            static::createFor(
                userId: $admin->id,
                type: $type,
                title: $title,
                body: $body,
                icon: $icon,
                link: $link,
                fromUserId: $fromUserId,
                groupKey: $groupKey ?? ('admin:'.$permission.'|'.$title),
                data: ['permission' => $permission],
            );
        }
    }
}
