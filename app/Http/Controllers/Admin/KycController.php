<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KycController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'submitted');

        $base = User::where('role', 'creator')
            ->where(fn ($query) => $query
                ->whereNotNull('payout_upi')
                ->orWhereNotNull('payout_account_name'));

        $counts = [
            'all' => (clone $base)->count(),
            'submitted' => (clone $base)->where('kyc_status', 'submitted')->count(),
            'verified' => (clone $base)->where('kyc_status', 'verified')->count(),
            'rejected' => (clone $base)->where('kyc_status', 'rejected')->count(),
        ];

        $creators = $base
            ->when($status !== 'all', fn ($query) => $query->where('kyc_status', $status))
            ->with('kycReviewedBy')
            ->orderByDesc('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('pages.admin.kyc', compact('creators', 'counts', 'status'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->isCreator(), 404);

        $validated = $request->validate([
            'status' => ['required', 'in:verified,rejected'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'note.required_if' => 'Tell the creator what needs fixing.',
        ]);

        $verified = $validated['status'] === 'verified';

        $user->update([
            'kyc_status' => $validated['status'],
            'kyc_note' => $validated['note'] ?? null,
            'kyc_reviewed_at' => now(),
            'kyc_reviewed_by' => Auth::id(),
            'payout_verified_at' => $verified ? now() : null,
            'payout_verified_by' => $verified ? Auth::id() : null,
        ]);

        Notification::createFor(
            userId: $user->id,
            type: 'payment',
            title: $verified ? 'Payout details verified' : 'Payout details need attention',
            body: $verified
                ? 'The platform verified your payout details. Withdrawals can now be transferred without extra checks.'
                : 'The platform could not verify your payout details. ' . ($validated['note'] ?? 'Please review and save them again.'),
            icon: $verified ? '✅' : '⚠️',
            link: '/creator/payouts',
            fromUserId: Auth::id()
        );

        return back()->with('success', 'KYC ' . $validated['status'] . ' for ' . $user->name . '.');
    }
}
