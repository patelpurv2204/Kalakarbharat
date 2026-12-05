<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    /**
     * Everything the platform holds about the signed-in person, as a JSON
     * download (profile, work, money and reviews).
     */
    public function export()
    {
        $user = Auth::user();

        $payload = [
            'exported_at' => now()->toIso8601String(),
            'profile' => $user->only([
                'id', 'name', 'email', 'phone', 'role', 'craft', 'level', 'rating',
                'bio', 'location', 'pincode', 'company_name', 'company_stage',
                'is_active', 'created_at',
            ]),
            'payout_details' => [
                'method' => $user->payout_method,
                'upi' => $user->payout_upi,
                'account_name' => $user->payout_account_name,
                'account_number' => $user->payout_account_number,
                'ifsc' => $user->payout_ifsc,
                'verified_at' => $user->payout_verified_at?->toIso8601String(),
            ],
            'campaigns_posted' => Campaign::where('brand_id', $user->id)
                ->get(['id', 'title', 'craft', 'budget', 'status', 'deadline', 'created_at']),
            'applications' => Application::where('creator_id', $user->id)
                ->with('campaign:id,title')
                ->get(['id', 'campaign_id', 'status', 'proposed_budget', 'cover_letter', 'created_at']),
            'payments_earned' => Payment::where('creator_id', $user->id)
                ->get(['id', 'campaign_id', 'amount', 'fee', 'net', 'status', 'created_at']),
            'payments_spent' => Payment::where('brand_id', $user->id)
                ->get(['id', 'campaign_id', 'amount', 'fee', 'net', 'status', 'created_at']),
            'withdrawals' => PayoutRequest::where('user_id', $user->id)
                ->get(['id', 'amount', 'tds_amount', 'net_amount', 'status', 'reference', 'created_at', 'processed_at']),
            'reviews_received' => Review::where('creator_id', $user->id)
                ->get(['id', 'campaign_id', 'rating', 'comment', 'created_at']),
            'reviews_written' => Review::where('brand_id', $user->id)
                ->get(['id', 'campaign_id', 'rating', 'comment', 'created_at']),
        ];

        return response()->json($payload, 200, [
            'Content-Disposition' => 'attachment; filename="kalakar-data-' . $user->id . '.json"',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Close the account. The record is soft deleted so payments, invoices and
     * payout history stay correct for everyone else.
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return back()->withErrors(['password' => 'Admin accounts must be removed by another super admin.']);
        }

        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.current_password' => 'That password does not match your account.',
        ]);

        $user->update(['is_active' => false]);
        $user->delete();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Your account has been closed. Your payment records are kept for accounting.');
    }
}
