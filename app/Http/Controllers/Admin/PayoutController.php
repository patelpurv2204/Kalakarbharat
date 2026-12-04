<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayoutController extends Controller
{
    /**
     * Money the platform is holding, split into payouts ready to release
     * (brand approved the work) and money still being held.
     */
    public function index()
    {
        $queued = Payment::where('status', 'escrow')
            ->whereNotNull('release_requested_at')
            ->with('campaign', 'brand', 'creator')
            ->orderBy('release_requested_at')
            ->get();

        $held = Payment::where('status', 'escrow')
            ->whereNull('release_requested_at')
            ->with('campaign', 'brand', 'creator')
            ->latest()
            ->get();

        $released = Payment::where('status', 'released')
            ->with('campaign', 'brand', 'creator', 'releasedBy')
            ->latest('released_at')
            ->take(20)
            ->get();

        return view('pages.admin.payouts', compact('queued', 'held', 'released'));
    }

    /**
     * Release escrowed money to the creator. Only the platform does this,
     * and only after the brand has approved the finished work.
     */
    public function release(Request $request, Payment $payment)
    {
        if ($payment->status !== 'escrow') {
            return back()->withErrors(['pay' => 'This payment is not in escrow.']);
        }

        if (! $payment->release_requested_at) {
            return back()->withErrors(['pay' => 'The brand has not approved the work yet.']);
        }

        if (! $payment->creator_id) {
            return back()->withErrors(['pay' => 'No creator is assigned to this kaam.']);
        }

        $payment->update([
            'status' => 'released',
            'released_at' => now(),
            'released_by' => Auth::id(),
        ]);

        $campaign = $payment->campaign;
        $amount = '₹' . number_format((float) $payment->net);

        // Bump the creator's completed-kaam counter
        $payment->creator?->increment('kaam_count');

        Notification::createFor(
            userId: $payment->creator_id,
            type: 'payment',
            title: 'Payment released for ' . $campaign->title,
            body: $amount . ' has been released to you by the platform! 🎉',
            icon: '💸',
            link: '/payments',
            fromUserId: Auth::id()
        );

        Notification::createFor(
            userId: $campaign->brand_id,
            type: 'payment',
            title: 'Payout completed for ' . $campaign->title,
            body: 'The platform released ' . $amount . ' to the creator. This kaam is now complete.',
            icon: '✅',
            link: '/payments',
            fromUserId: Auth::id()
        );

        // Mark campaign complete
        $campaign->update(['status' => 'completed']);

        return back()->with('success', $amount . ' released to ' . ($payment->creator->name ?? 'the creator') . '.');
    }
}
