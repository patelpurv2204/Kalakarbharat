<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\PayoutRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayoutRequestController extends Controller
{
    public function index()
    {
        $pending = PayoutRequest::where('status', 'pending')->with('user')->oldest()->get();
        $approved = PayoutRequest::where('status', 'approved')->with('user')->oldest()->get();
        $history = PayoutRequest::whereIn('status', ['paid', 'rejected'])
            ->with(['user', 'processedBy'])
            ->latest('processed_at')
            ->take(50)
            ->get();

        return view('pages.admin.payout-requests', compact('pending', 'approved', 'history'));
    }

    public function approve(Request $request, PayoutRequest $payoutRequest)
    {
        if ($payoutRequest->status !== 'pending') {
            return back()->withErrors(['payout' => 'Only pending requests can be approved.']);
        }

        $request->validate(['admin_note' => 'nullable|string|max:255']);

        $payoutRequest->update([
            'status' => 'approved',
            'admin_note' => $request->admin_note,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        $this->notify(
            $payoutRequest,
            'Payout approved',
            'Your ₹' . number_format((float) $payoutRequest->amount) . ' withdrawal was approved. The money will be transferred shortly.',
            '✅'
        );

        return back()->with('success', 'Payout approved for ' . ($payoutRequest->user->name ?? 'the creator') . '.');
    }

    public function markPaid(Request $request, PayoutRequest $payoutRequest)
    {
        if ($payoutRequest->status !== 'approved') {
            return back()->withErrors(['payout' => 'Approve the request before marking it paid.']);
        }

        $request->validate(['admin_note' => 'nullable|string|max:255']);

        $payoutRequest->update([
            'status' => 'paid',
            'admin_note' => $request->admin_note ?: $payoutRequest->admin_note,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        $this->notify(
            $payoutRequest,
            'Payout sent',
            '₹' . number_format((float) $payoutRequest->amount) . ' has been sent to you. Check your bank details.',
            '🏦'
        );

        return back()->with('success', 'Payout marked as paid.');
    }

    public function reject(Request $request, PayoutRequest $payoutRequest)
    {
        if (! in_array($payoutRequest->status, ['pending', 'approved'], true)) {
            return back()->withErrors(['payout' => 'This request has already been settled.']);
        }

        $request->validate(['admin_note' => 'nullable|string|max:255']);

        $payoutRequest->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        $this->notify(
            $payoutRequest,
            'Payout request declined',
            'Your ₹' . number_format((float) $payoutRequest->amount) . ' withdrawal was declined.'
                . ($request->admin_note ? ' Reason: ' . $request->admin_note : ' The money is back in your balance.'),
            '⚠️'
        );

        return back()->with('success', 'Payout request rejected.');
    }

    private function notify(PayoutRequest $payoutRequest, string $title, string $body, string $icon): void
    {
        Notification::createFor(
            userId: $payoutRequest->user_id,
            type: 'payment',
            title: $title,
            body: $body,
            icon: $icon,
            link: '/creator/payouts',
            fromUserId: Auth::id()
        );
    }
}
