<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Full notification history page (the bell panel's "View all").
     */
    public function page()
    {
        $notifications = Notification::forUser(Auth::id())
            ->latest()
            ->with('fromUser')
            ->limit(200)
            ->get();

        $unreadCount = Notification::forUser(Auth::id())->unread()->count();

        return view('pages.shared.notifications', compact('notifications', 'unreadCount'));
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
     * Get notifications for the current user (AJAX)
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        $limit = min((int) $request->query('limit', 15), 50);

        $notifications = Notification::forUser($user->id)
            ->latest()
            ->with('fromUser')
            ->limit($limit)
            ->get()
            ->map(fn ($n) => [
                'id' => $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'body' => $n->body,
                'icon' => $n->icon,
                'link' => $n->link,
                'is_read' => $n->is_read,
                'from_name' => $n->fromUser?->name,
                'from_initial' => $n->fromUser?->getAvatarInitial(),
                'from_color_1' => $n->fromUser?->avatar_color_1,
                'from_color_2' => $n->fromUser?->avatar_color_2,
                'from_avatar' => $n->fromUser?->avatar ? asset('storage/'.$n->fromUser->avatar) : null,
                'created_at' => $n->created_at->diffForHumans(),
                'created_at_full' => $n->created_at->toIso8601String(),
            ]);

        $unreadCount = Notification::forUser($user->id)->unread()->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Get unread count only (lightweight poll)
     */
    public function unreadCount(): JsonResponse
    {
        $user = Auth::user();
        $count = Notification::forUser($user->id)->unread()->count();

        return response()->json(['unread_count' => $count]);
    }

    /**
     * Mark a notification as read
     */
    public function markRead(Notification $notification): JsonResponse
    {
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->markAsRead();

        $unreadCount = Notification::forUser(Auth::id())->unread()->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark all notifications as read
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
     * Delete a notification
     */
    public function destroy(Notification $notification): JsonResponse
    {
        if ($notification->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->delete();

        $unreadCount = Notification::forUser(Auth::id())->unread()->count();

        return response()->json(['success' => true, 'unread_count' => $unreadCount]);
    }
}
