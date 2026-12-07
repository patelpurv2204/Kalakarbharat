<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Full notification history page with type / read filters, pagination and
     * bulk actions.
     */
    public function page(Request $request)
    {
        $request->validate([
            'type' => 'nullable|string|max:40',
            'state' => 'nullable|in:all,unread,read',
            'page' => 'nullable|integer|min:1',
        ]);

        $type = (string) $request->query('type', 'all');
        $state = (string) $request->query('state', 'all');
        $types = NotificationPreference::EVENTS;

        $notifications = Notification::forUser(Auth::id())
            ->latest()
            ->with('fromUser')
            ->when($type !== 'all' && array_key_exists($type, $types), fn ($query) => $query->where('type', $type))
            ->when($state === 'unread', fn ($query) => $query->unread())
            ->when($state === 'read', fn ($query) => $query->read())
            ->paginate(25)
            ->withQueryString();

        $unreadCount = Notification::forUser(Auth::id())->unread()->count();

        return view('pages.shared.notifications', compact('notifications', 'unreadCount', 'types', 'type', 'state'));
    }

    /**
     * Mark every notification read from the history page.
     */
    public function readAllPage()
    {
        Notification::forUser(Auth::id())->unread()->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Bulk actions from the history page.
     */
    public function bulk(Request $request)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:read,unread,delete'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $query = Notification::forUser(Auth::id())->whereIn('id', $validated['ids']);

        match ($validated['action']) {
            'read' => $query->update(['is_read' => true]),
            'unread' => $query->update(['is_read' => false]),
            'delete' => $query->delete(),
        };

        return back()->with('success', 'Notifications updated.');
    }

    /**
     * Open a notification: mark it read and follow its link.
     */
    public function openPage(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsRead();

        return $notification->link ? redirect($notification->link) : back();
    }

    /**
     * Mark one notification read without leaving the history page.
     */
    public function markReadPage(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsRead();

        return back();
    }

    /**
     * Get notifications for the current user (AJAX / polling fallback).
     *
     * Pass since_id after a reconnection to fetch only what was missed.
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        $limit = min((int) $request->query('limit', 15), 50);
        $sinceId = max(0, (int) $request->query('since_id', 0));

        $notifications = Notification::forUser($user->id)
            ->when($sinceId > 0, fn ($query) => $query->afterId($sinceId))
            ->when($sinceId === 0, fn ($query) => $query->latest())
            ->when($sinceId > 0, fn ($query) => $query->orderBy('id'))
            ->with('fromUser')
            ->limit($limit)
            ->get()
            ->map(fn ($n) => $this->payload($n));

        $unreadCount = Notification::forUser($user->id)->unread()->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
            'last_id' => Notification::forUser($user->id)->max('id') ?? 0,
            'since_id' => $sinceId,
        ]);
    }

    /**
     * Get unread count only (lightweight poll).
     */
    public function unreadCount(): JsonResponse
    {
        $user = Auth::user();
        $count = Notification::forUser($user->id)->unread()->count();

        return response()->json(['unread_count' => $count]);
    }

    /**
     * Mark a notification as read.
     */
    public function markRead(Notification $notification): JsonResponse
    {
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'unread_count' => Notification::forUser(Auth::id())->unread()->count(),
        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllRead(): JsonResponse
    {
        $user = Auth::user();

        Notification::forUser($user->id)
            ->unread()
            ->update(['is_read' => true]);

        return response()->json(['success' => true, 'unread_count' => 0]);
    }

    /**
     * Delete a notification.
     */
    public function destroy(Notification $notification): JsonResponse
    {
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->delete();

        return response()->json([
            'success' => true,
            'unread_count' => Notification::forUser(Auth::id())->unread()->count(),
        ]);
    }

    /**
     * Shape shared by the dropdown, toasts and the polling endpoint.
     */
    private function payload(Notification $n): array
    {
        return [
            'id' => $n->id,
            'type' => $n->type,
            'title' => $n->title,
            'body' => $n->body,
            'icon' => $n->icon,
            'link' => $n->link,
            'group_key' => $n->group_key,
            'data' => $n->data ?? [],
            'is_read' => $n->is_read,
            'from_name' => $n->fromUser?->name,
            'from_initial' => $n->fromUser?->getAvatarInitial(),
            'from_color_1' => $n->fromUser?->avatar_color_1,
            'from_color_2' => $n->fromUser?->avatar_color_2,
            'from_avatar' => $n->fromUser?->avatar ? asset('storage/'.$n->fromUser->avatar) : null,
            'created_at' => $n->created_at->diffForHumans(),
            'created_at_full' => $n->created_at->toIso8601String(),
        ];
    }
}
