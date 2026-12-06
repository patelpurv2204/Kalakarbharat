<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * The inbox: every conversation the signed-in person belongs to, newest
     * activity first, with the selected thread open and marked read.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $seesEveryThread = $user->isAdmin() && $user->canAdmin('user-details');

        $conversations = Conversation::query()
            ->when(! $seesEveryThread, fn ($query) => $query
                ->whereHas('participants', fn ($q) => $q->where('users.id', $user->id)))
            ->with(['participants', 'campaign', 'latestMessage'])
            ->withCount(['messages as unread_count' => fn ($query) => $query
                ->where('sender_id', '!=', $user->id)
                ->where('is_read', false)])
            ->withMax('messages', 'created_at')
            ->orderByDesc('messages_max_created_at')
            ->get();

        // Only a conversation the user actually belongs to can be opened.
        $activeChat = $conversations->firstWhere('id', (int) $request->query('chat'))
            ?? $conversations->first();

        if ($activeChat) {
            $this->authorize('view', $activeChat);

            $activeChat->load(['participants', 'campaign', 'messages.sender']);

            // Opening your own thread counts as reading it; a support admin
            // looking in must not clear the participants' unread badges.
            if ($activeChat->hasParticipant($user)) {
                $activeChat->markReadFor($user);
                $activeChat->messages->each(fn (Message $message) => $message->is_read = true);
            }
        }

        return view('pages.shared.messages', compact('conversations', 'activeChat', 'user'));
    }

    /**
     * Open (or reopen) a conversation with the other side of a kaam.
     */
    public function start(Request $request, User $user)
    {
        $me = Auth::user();

        abort_if($me->isAdmin(), 403, 'Admins can read conversations from the inbox but cannot start one.');
        abort_unless(in_array($user->role, ['creator', 'brand'], true), 403);
        abort_if((int) $user->id === (int) $me->id, 403, 'You cannot message yourself.');

        $request->validate(['campaign_id' => 'nullable|exists:campaigns,id']);

        $campaignId = $request->filled('campaign_id') ? (int) $request->input('campaign_id') : null;

        if ($campaignId) {
            $campaign = Campaign::findOrFail($campaignId);
            $isBrand = (int) $campaign->brand_id === (int) $me->id || (int) $campaign->brand_id === (int) $user->id;

            abort_unless($isBrand, 403, 'You can only message about a kaam you are part of.');

            $creatorId = Application::where('campaign_id', $campaign->id)
                ->whereIn('creator_id', [$me->id, $user->id])
                ->value('creator_id');

            abort_unless($creatorId, 403, 'You can only message about a kaam you are part of.');
        }

        $conversation = Conversation::between($me->id, $user->id, $campaignId);

        return redirect()
            ->route('messages', ['chat' => $conversation->id])
            ->with('success', 'Conversation with ' . $user->name . ' is open.');
    }

    /**
     * Send a message and tell the other side once per thread (not once per
     * keystroke), so a burst of messages is a single notification and email.
     */
    public function send(Request $request, Conversation $conversation)
    {
        $this->authorize('send', $conversation);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Write a message first.',
            'body.max' => 'A message can be up to 2000 characters.',
        ]);

        $body = trim($validated['body']);

        if ($body === '') {
            return back()->withErrors(['body' => 'Write a message first.']);
        }

        $user = Auth::user();

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'body' => $body,
        ]);

        $recipient = $conversation->otherParticipant($user);
        $link = '/messages?chat=' . $conversation->id;

        if ($recipient) {
            $alreadyTold = Notification::where('user_id', $recipient->id)
                ->where('type', 'message')
                ->where('link', $link)
                ->where('created_at', '>=', now()->subMinutes(15))
                ->exists();

            if (! $alreadyTold) {
                Notification::createFor(
                    userId: $recipient->id,
                    type: 'message',
                    title: 'New message from ' . $user->name,
                    body: \Illuminate\Support\Str::limit($message->body, 90),
                    icon: '💬',
                    link: $link,
                    fromUserId: $user->id
                );
            }
        }

        return back();
    }
}
