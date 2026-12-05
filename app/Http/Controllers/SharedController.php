<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Conversation;
use App\Models\Delivery;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SharedController extends Controller
{
    public function campaigns()
    {
        $user = Auth::user();

        if ($user->isBrand()) {
            $campaigns = Campaign::where('brand_id', $user->id)
                ->withCount('applications')
                ->latest()
                ->get();
        } elseif ($user->isAdmin()) {
            $campaigns = Campaign::with('brand')->withCount('applications')->latest()->get();
        } else {
            // Creators only ever see funded, open kaam. Brands in the creator's
            // own pincode are listed first so nearby work is easy to find.
            $campaigns = Campaign::funded()
                ->where('status', 'open')
                ->with('brand')
                ->withCount('applications')
                ->when($user->pincode, fn ($query, $pincode) => $query->orderByRaw(
                    'CASE WHEN (SELECT pincode FROM users WHERE users.id = campaigns.brand_id) = ? THEN 0 ELSE 1 END',
                    [$pincode]
                ))
                ->orderByDesc('created_at')
                ->get();
        }

        return view('pages.shared.campaigns', compact('campaigns', 'user'));
    }

    public function campaignDetail(Campaign $campaign)
    {
        $user = Auth::user();

        // Unfunded kaam never exists for creators: there is no money behind it.
        if ($user->isCreator() && ! $campaign->isFunded()) {
            abort(404);
        }

        $campaign->load('brand', 'applications.creator');
        $hasApplied = $user->isCreator() && Application::where('campaign_id', $campaign->id)
            ->where('creator_id', $user->id)->exists();

        $acceptedApplication = $campaign->acceptedApplication();
        $acceptedCreatorId = $acceptedApplication?->creator_id;
        $creatorName = $acceptedApplication?->creator?->name;
        $isOwner = $user->isBrand() && (int) $campaign->brand_id === (int) $user->id;

        // This page is the brand's inbox now, so opening it counts as having
        // seen the creator's uploads (their tracker shows the 👁 marker).
        if ($isOwner) {
            $campaign->deliveries()->whereNull('seen_at')->update(['seen_at' => now()]);
        }

        $canMessage = $acceptedCreatorId && ((int) $acceptedCreatorId === (int) $user->id || $isOwner);

        // The brand runs this kaam from here: money state, milestone checklist
        // and every update on the campaign in one place.
        $payment = $campaign->payments()->latest()->first();
        $topUpDue = $campaign->topUpDue();
        $milestones = $isOwner
            ? $campaign->milestones()->with('creator')->orderBy('order')->get()
            : collect();
        $updates = $isOwner ? $this->campaignUpdates($campaign, $payment) : [];

        return view('pages.shared.campaign-detail', compact(
            'campaign', 'user', 'hasApplied', 'canMessage', 'acceptedCreatorId', 'creatorName',
            'isOwner', 'payment', 'topUpDue', 'milestones', 'updates'
        ));
    }

    /**
     * One timeline of everything that happened on this kaam — funding,
     * proposals, milestones, uploads and the payment's trip out of escrow —
     * so the brand never has to hunt across pages for an update.
     */
    private function campaignUpdates(Campaign $campaign, ?Payment $payment): array
    {
        $updates = [];

        $add = function ($at, string $icon, string $title, ?string $body = null, ?string $url = null) use (&$updates) {
            if (! $at) {
                return;
            }

            $updates[] = ['at' => $at, 'icon' => $icon, 'title' => $title, 'body' => $body, 'url' => $url];
        };

        $add(
            $campaign->funded_at,
            '🔒',
            'Budget secured in escrow',
            '₹' . number_format((float) $campaign->budget) . ' is held by the platform until you approve the work.'
        );

        foreach ($campaign->applications()->with('creator')->get() as $application) {
            $name = $application->creator->name ?? 'A creator';

            $add(
                $application->created_at,
                '📋',
                $name . ' sent a proposal',
                $application->proposed_budget
                    ? '₹' . number_format((float) $application->proposed_budget) . ' proposed.'
                    : null
            );

            if ($application->status === 'accepted') {
                $add(
                    $application->updated_at,
                    '🤝',
                    'You hired ' . $name,
                    'Agreed rate ₹' . number_format($campaign->agreedAmount()) . '.'
                );
            }
        }

        foreach ($campaign->milestones()->orderBy('order')->get() as $milestone) {
            $add($milestone->created_at, '🎯', 'Milestone added: ' . $milestone->title);

            if ($milestone->status === 'approved') {
                $add($milestone->updated_at, '✅', 'Milestone approved: ' . $milestone->title);
            } elseif ($milestone->status === 'revision') {
                $add($milestone->updated_at, '🔄', 'Revision requested: ' . $milestone->title, $milestone->revision_notes);
            } elseif ($milestone->status === 'submitted') {
                $add($milestone->updated_at, '📤', 'Milestone submitted: ' . $milestone->title, 'Waiting for your review.');
            }
        }

        // Uploaded work lives in the timeline too: the brand opens the file from
        // here instead of hunting for a separate received-work page.
        foreach ($campaign->deliveries()->with('creator', 'milestone')->get() as $delivery) {
            $details = collect([
                $delivery->sizeHuman(),
                $delivery->milestone?->title ? 'for milestone: ' . $delivery->milestone->title : null,
                $delivery->note ? '💬 ' . $delivery->note : null,
            ])->filter()->implode(' · ');

            $add(
                $delivery->created_at,
                '📎',
                ($delivery->creator->name ?? 'The creator') . ' uploaded ' . $delivery->file_name,
                $details ?: null,
                asset('storage/' . $delivery->file_path)
            );
        }

        if ($payment?->release_requested_at) {
            $add(
                $payment->release_requested_at,
                '👍',
                'You approved the finished work',
                '₹' . number_format((float) $payment->net) . ' is queued for release to the creator.'
            );
        }

        if ($payment?->released_at) {
            $add(
                $payment->released_at,
                '💸',
                'Payment released to the creator',
                '₹' . number_format((float) $payment->net) . ' paid. This kaam is complete.'
            );
        }

        $review = Review::where('campaign_id', $campaign->id)
            ->where('brand_id', $campaign->brand_id)
            ->first();

        if ($review) {
            $add(
                $review->created_at,
                '⭐',
                'You reviewed the creator',
                $review->rating . '/5' . ($review->comment ? ' — ' . \Illuminate\Support\Str::limit($review->comment, 80) : '')
            );
        }

        usort($updates, fn ($a, $b) => $b['at'] <=> $a['at']);

        return array_slice($updates, 0, 15);
    }

    public function applyToCampaign(Request $request, Campaign $campaign)
    {
        $user = Auth::user();

        if (! $user->isCreator()) {
            abort(403, 'Only creators can apply to a kaam.');
        }

        $request->validate([
            'cover_letter' => 'nullable|string|max:2000',
            'proposed_budget' => 'nullable|numeric|min:100',
        ]);

        if (! $campaign->isFunded()) {
            return back()->withErrors(['apply' => 'This kaam is not funded yet, so it cannot be applied to.']);
        }

        if ($campaign->status !== 'open') {
            return back()->withErrors(['apply' => 'This kaam is no longer accepting proposals.']);
        }

        if ($campaign->brand_id === $user->id) {
            return back()->withErrors(['apply' => 'You cannot apply to your own kaam.']);
        }

        if (Application::where('campaign_id', $campaign->id)->where('creator_id', $user->id)->exists()) {
            return back()->withErrors(['apply' => 'You have already applied to this kaam.']);
        }

        $application = Application::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $user->id,
            'cover_letter' => $request->cover_letter,
            'proposed_budget' => $request->proposed_budget,
            'status' => 'pending',
        ]);

        // The first proposal holds the kaam for one hour so the brand has to
        // answer it before other creators can take the slot.
        if ($campaign->claimed_by === null) {
            $campaign->forceFill([
                'claimed_by' => $user->id,
                'claimed_at' => now(),
            ])->save();
        }

        $campaign->increment('applicants_count');

        Notification::createFor(
            userId: $campaign->brand_id,
            type: 'application',
            title: $user->name . ' applied to ' . $campaign->title,
            body: '₹' . number_format((float) ($application->proposed_budget ?? $campaign->budget)) . ' proposed. Answer within an hour to secure the creator.',
            icon: '📋',
            link: '/brand/applicants',
            fromUserId: $user->id
        );

        return back()->with('success', 'Application submitted! The brand has one hour to respond.');
    }

    /**
     * Start (or reopen) a conversation with another user.
     */
    public function startConversation(Request $request, User $user)
    {
        $me = Auth::user();

        if ((int) $user->id === (int) $me->id) {
            return back()->withErrors(['chat' => 'You cannot message yourself.']);
        }

        $request->validate(['campaign_id' => 'nullable|exists:campaigns,id']);

        $campaignId = $request->input('campaign_id');

        $conversation = Conversation::where('campaign_id', $campaignId)
            ->whereHas('participants', fn ($query) => $query->where('users.id', $me->id))
            ->whereHas('participants', fn ($query) => $query->where('users.id', $user->id))
            ->first();

        if (! $conversation) {
            $conversation = Conversation::create(['campaign_id' => $campaignId]);
            $conversation->participants()->attach([$me->id, $user->id]);
        }

        return redirect()
            ->route('messages', ['chat' => $conversation->id])
            ->with('success', 'Conversation with ' . $user->name . ' is open.');
    }

    public function creatorProfile(User $user)
    {
        $viewer = Auth::user();

        $hired = $user->applications()
            ->where('status', 'accepted')
            ->with('campaign.brand')
            ->latest()
            ->get();

        $deliveryCount = Delivery::where('creator_id', $user->id)->count();
        $reviews = $user->reviewsReceived()->with('brand', 'campaign')->latest()->get();
        $averageRating = $reviews->avg('rating');

        return view('pages.shared.creator-card', compact('user', 'viewer', 'hired', 'deliveryCount', 'reviews', 'averageRating'));
    }

    public function payments()
    {
        $user = Auth::user();

        if ($user->isCreator()) {
            $payments = Payment::where('creator_id', $user->id)->with('campaign', 'brand')->latest()->get();
        } elseif ($user->isBrand()) {
            $payments = Payment::where('brand_id', $user->id)->with('campaign', 'creator')->latest()->get();
        } else {
            $payments = Payment::with('campaign', 'creator', 'brand')->latest()->get();
        }

        $total = $user->isAdmin() ? $payments->sum('fee') : $payments->sum($user->isBrand() ? 'amount' : 'net');
        $escrow = $payments->where('status', 'escrow')->sum('amount');
        $pending = $payments->where('status', 'pending')->sum('amount');

        return view('pages.shared.payments', compact('payments', 'user', 'total', 'escrow', 'pending'));
    }

    public function messages(Request $request)
    {
        $user = Auth::user();
        $conversations = Conversation::whereHas('participants', function ($q) use ($user) {
            $q->where('users.id', $user->id);
        })
            ->with(['participants', 'campaign', 'messages' => function ($q) {
                $q->latest();
            }])
            // Most recently active conversation first.
            ->withMax('messages', 'created_at')
            ->orderByDesc('messages_max_created_at')
            ->get();

        // Open the conversation from ?chat=ID (only if the user is part of it), else the first one
        $activeChat = $conversations->firstWhere('id', (int) $request->query('chat'))
            ?? $conversations->first();

        return view('pages.shared.messages', compact('conversations', 'activeChat', 'user'));
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->participants()->where('users.id', Auth::id())->exists(), 403);
        $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'body' => $request->body,
        ]);

        return back();
    }
}
