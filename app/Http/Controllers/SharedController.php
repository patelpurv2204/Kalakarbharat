<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SharedController extends Controller
{
    public function campaigns()
    {
        $user = Auth::user();

        if ($user->isBrand()) {
            $campaigns = Campaign::where('brand_id', $user->id)->withCount('applications')->get();
        } elseif ($user->isAdmin()) {
            $campaigns = Campaign::with('brand')->withCount('applications')->latest()->get();
        } else {
            $campaigns = Campaign::where('status', 'open')->withCount('applications')->get();
        }

        return view('pages.shared.campaigns', compact('campaigns', 'user'));
    }

    public function campaignDetail(Campaign $campaign)
    {
        $user = Auth::user();
        $campaign->load('brand', 'applications.creator');
        $hasApplied = $user->isCreator() && Application::where('campaign_id', $campaign->id)
            ->where('creator_id', $user->id)->exists();

        return view('pages.shared.campaign-detail', compact('campaign', 'user', 'hasApplied'));
    }

    public function applyToCampaign(Request $request, Campaign $campaign)
    {
        $user = Auth::user();

        Application::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $user->id,
            'cover_letter' => $request->cover_letter,
            'proposed_budget' => $request->proposed_budget,
        ]);

        $campaign->increment('applicants_count');

        return back()->with('success', 'Application submitted!');
    }

    public function payments()
    {
        $user = Auth::user();

        if ($user->isCreator()) {
            $payments = Payment::where('creator_id', $user->id)->with('campaign', 'brand')->get();
        } elseif ($user->isBrand()) {
            $payments = Payment::where('brand_id', $user->id)->with('campaign', 'creator')->get();
        } else {
            $payments = Payment::with('campaign', 'creator', 'brand')->get();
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
        })->with(['participants', 'campaign', 'messages' => function ($q) {
            $q->latest();
        }])->get();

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
