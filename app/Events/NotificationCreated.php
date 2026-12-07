<?php

namespace App\Events;

use App\Models\Notification;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * A notification row was written. Broadcast after the transaction commits so
 * a websocket listener can never see an alert for money that rolled back.
 */
class NotificationCreated implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Dedicated queue so a slow realtime fan-out never holds up the emails and
     * regular jobs on the default queue.
     */
    public string $queue = 'broadcasts';

    public function __construct(
        public Notification $notification,
        public int $unreadCount,
    ) {}

    /**
     * The owner's private channel always; platform admins additionally hear it
     * on the shared admin channels their role grants.
     *
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        $channels = [new PrivateChannel('App.Models.User.'.$this->notification->user_id)];

        $recipient = $this->notification->user;

        if ($recipient?->isAdmin()) {
            $channels[] = new PrivateChannel('admins');

            $permission = $this->notification->data['permission'] ?? null;

            if (is_string($permission) && $permission !== '') {
                $channels[] = new PrivateChannel('admin.permission.'.$permission);
            }
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'notification.created';
    }

    public function broadcastWith(): array
    {
        $notification = $this->notification;

        return [
            'id' => $notification->id,
            'type' => $notification->type,
            'title' => $notification->title,
            'body' => $notification->body,
            'icon' => $notification->icon,
            'link' => $notification->link,
            'group_key' => $notification->group_key,
            'data' => $notification->data ?? [],
            'is_read' => (bool) $notification->is_read,
            'created_at' => $notification->created_at?->toIso8601String(),
            'created_at_human' => $notification->created_at?->diffForHumans(),
            'unread_count' => $this->unreadCount,
        ];
    }
}
