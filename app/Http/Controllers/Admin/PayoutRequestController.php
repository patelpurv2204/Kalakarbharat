<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PayoutApprovedMail;
use App\Mail\PayoutPaidMail;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\User;
use App\Services\EscrowService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * The platform side of the money flow:
 *
 *  1. Escrow release — the brand approved the work, so the held money goes to
 *     the creator.
 *  2. Creator withdrawals — verify the destination, approve, pay and record
 *     the transfer reference plus TDS.
 */
class PayoutRequestController extends Controller
{
    public function index()
    {
        $awaitingRelease = Payment::where('status', 'escrow')
            ->whereNotNull('release_requested_at')
            ->with('campaign', 'creator', 'brand')
            ->latest('release_requested_at')
            ->get();

        // Newest first everywhere: the latest money movement is the one the
        // admin usually needs to act on.
        $pending = PayoutRequest::where('status', 'pending')->with('user')->latest()->get();
        $approved = PayoutRequest::where('status', 'approved')->with('user')->latest('processed_at')->get();
        $history = PayoutRequest::whereIn('status', ['paid', 'rejected'])
            ->with(['user', 'processedBy'])
            ->latest('processed_at')
            ->take(50)
            ->get();

        // Creators who saved payout details the platform has not checked yet.
        $pendingVerification = User::where('role', 'creator')
            ->whereNotNull('payout_method')
            ->whereNull('payout_verified_at')
            ->latest('updated_at')
            ->get();

        $stats = [
            'awaiting_release_count' => $awaitingRelease->count(),
            'awaiting_release_amount' => round((float) $awaitingRelease->sum('net'), 2),
            'pending_count' => $pending->count(),
            'pending_amount' => round((float) $pending->sum('amount'), 2),
            'approved_count' => $approved->count(),
            'approved_amount' => round((float) $approved->sum('amount'), 2),
            'paid_amount' => round((float) PayoutRequest::where('status', 'paid')->sum('amount'), 2),
            'paid_count' => PayoutRequest::where('status', 'paid')->count(),
            'escrow_held' => round((float) Payment::where('status', 'escrow')->sum('amount'), 2),
            'tds_collected' => round((float) PayoutRequest::where('status', 'paid')->sum('tds_amount'), 2),
            'unverified_count' => $pendingVerification->count(),
        ];

        return view('pages.admin.payouts', compact(
            'awaitingRelease', 'pending', 'approved',
            'history', 'pendingVerification', 'stats'
        ));
    }

    /**
     * Release a brand-approved escrow payment to the creator.
     */
    public function release(Request $request, Payment $payment)
    {
        $request->validate(['admin_note' => 'nullable|string|max:255']);

        $error = app(EscrowService::class)->release($payment);

        if ($error !== '') {
            return back()->withErrors(['pay' => $error]);
        }

        return back()->with('success', '₹' . number_format((float) $payment->net) . ' released to ' . ($payment->creator->name ?? 'the creator') . '.');
    }

    /**
     * Pay a brand-approved, escrow-held payment to the creator directly from
     * the platform fund — same escrow payout as Release, surfaced as a
     * separate action for admins who have no brand refund path to trigger.
     */
    public function payCreator(Request $request, Payment $payment)
    {
        $request->validate(['admin_note' => 'nullable|string|max:255']);

        $error = app(EscrowService::class)->release($payment);

        if ($error !== '') {
            return back()->withErrors(['pay' => $error]);
        }

        return back()->with('success', '₹' . number_format((float) $payment->net) . ' paid to ' . ($payment->creator->name ?? 'the creator') . ' from the platform fund.');
    }

    /**
     * Record that the platform checked a creator's UPI/bank details.
     */
    public function verifyDetails(User $user)
    {
        if (! $user->isCreator() || ! $user->hasPayoutDetails()) {
            return back()->withErrors(['verify' => 'This creator has no payout details saved yet.']);
        }

        $user->update([
            'payout_verified_at' => now(),
            'payout_verified_by' => Auth::id(),
        ]);

        Notification::createFor(
            userId: $user->id,
            type: 'payment',
            title: 'Payout details verified',
            body: 'Your payout destination ' . ($user->payoutSummary() ?? '') . ' has been checked by the platform.',
            icon: '🛡️',
            link: '/creator/payouts',
            fromUserId: Auth::id()
        );

        return back()->with('success', $user->name . "'s payout details are now verified.");
    }

    public function approve(Request $request, PayoutRequest $payoutRequest)
    {
        if ($payoutRequest->status !== 'pending') {
            return back()->withErrors(['payout' => 'Only pending requests can be approved.']);
        }

        $request->validate(['admin_note' => 'nullable|string|max:255']);

        $payoutRequest->update([
            'status' => 'approved',
            'admin_note' => $request->admin_note ?: $payoutRequest->admin_note,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        $this->notify(
            $payoutRequest,
            'Withdrawal approved',
            'Your ₹' . number_format((float) $payoutRequest->amount) . ' withdrawal was approved. The money will be transferred to ' . ($payoutRequest->payout_details ?: 'your saved payout details') . ' shortly.',
            '✅'
        );

        if ($payoutRequest->user) {
            \App\Support\Mailer::deliver($payoutRequest->user, new PayoutApprovedMail(
                $payoutRequest->user->name,
                (float) $payoutRequest->amount
            ));
        }

        return back()->with('success', 'Withdrawal approved for ' . ($payoutRequest->user->name ?? 'the creator') . '.');
    }

    public function markPaid(Request $request, PayoutRequest $payoutRequest)
    {
        if ($payoutRequest->status !== 'approved') {
            return back()->withErrors(['payout' => 'Approve the request before marking it paid.']);
        }

        $request->validate([
            'admin_note' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:120',
        ]);

        $tds = $this->tdsFor($payoutRequest);
        $net = round((float) $payoutRequest->amount - $tds, 2);

        $payoutRequest->update([
            'status' => 'paid',
            'tds_amount' => $tds,
            'net_amount' => $net,
            'admin_note' => $request->admin_note ?: $payoutRequest->admin_note,
            'reference' => $request->reference ?: $payoutRequest->reference,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        $this->notify(
            $payoutRequest,
            'Withdrawal sent',
            '₹' . number_format($net) . ' has been sent to you.'
                . ($tds > 0 ? ' (₹' . number_format($tds) . ' TDS deducted under section 194J.)' : '')
                . ($request->reference ? ' Transfer reference: ' . $request->reference . '.' : ' Check your bank details.'),
            '🏦'
        );

        if ($payoutRequest->user) {
            \App\Support\Mailer::deliver($payoutRequest->user, new PayoutPaidMail(
                $payoutRequest->user->name,
                $net,
                $request->reference ?: $payoutRequest->reference,
                $tds
            ));
        }

        return back()->with('success', 'Withdrawal marked as paid' . ($tds > 0 ? ' — ₹' . number_format($tds) . ' TDS recorded.' : '.'));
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
            'Withdrawal declined',
            'Your ₹' . number_format((float) $payoutRequest->amount) . ' withdrawal was declined.'
                . ($request->admin_note ? ' Reason: ' . $request->admin_note : ' The money is back in your available balance.'),
            '⚠️'
        );

        return back()->with('success', 'Withdrawal request rejected.');
    }


    /**
     * Section 194J: 10% TDS once a creator crosses ₹30,000 in a financial year.
     */
    private function tdsFor(PayoutRequest $payoutRequest): float
    {
        $creator = $payoutRequest->user;

        if (! $creator) {
            return 0.0;
        }

        $year = now()->month >= 4 ? now()->year : now()->year - 1;
        $financialYearStart = Carbon::create($year, 4, 1)->startOfDay();

        $alreadyPaid = (float) PayoutRequest::where('user_id', $creator->id)
            ->where('status', 'paid')
            ->where('processed_at', '>=', $financialYearStart)
            ->sum('amount');

        $total = $alreadyPaid + (float) $payoutRequest->amount;

        return $total > 30000 ? round((float) $payoutRequest->amount * 0.10, 2) : 0.0;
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
