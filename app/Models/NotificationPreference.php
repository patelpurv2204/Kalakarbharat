<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    /**
     * Every event type a person can tune. Unknown types always deliver so a
     * new feature can never be silently muted.
     */
    public const EVENTS = [
        'application' => 'Applications & proposals',
        'message' => 'Messages',
        'milestone' => 'Milestones & deliveries',
        'deadline' => 'Deadline reminders',
        'payment' => 'Payments, payouts & KYC',
        'review' => 'Reviews',
        'campaign' => 'Campaign updates',
        'account' => 'Account & security',
        'system' => 'Platform announcements',
    ];

    protected $fillable = ['user_id', 'event', 'in_app', 'email'];

    protected $casts = [
        'in_app' => 'boolean',
        'email' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Defaults are "on" until the person saves a preference.
     */
    public static function allows(int $userId, string $event, string $channel): bool
    {
        if (! array_key_exists($event, self::EVENTS) || ! in_array($channel, ['in_app', 'email'], true)) {
            return true;
        }

        $preference = static::where('user_id', $userId)->where('event', $event)->first();

        return $preference ? (bool) $preference->{$channel} : true;
    }

    /**
     * [event => ['in_app' => bool, 'email' => bool]] with defaults filled in.
     */
    public static function forUser(int $userId): array
    {
        $saved = static::where('user_id', $userId)->get()->keyBy('event');

        $preferences = [];

        foreach (self::EVENTS as $event => $label) {
            $row = $saved->get($event);

            $preferences[$event] = [
                'in_app' => $row ? (bool) $row->in_app : true,
                'email' => $row ? (bool) $row->email : true,
            ];
        }

        return $preferences;
    }
}
