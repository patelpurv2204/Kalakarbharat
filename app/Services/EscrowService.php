<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * The only way money leaves escrow: paying the creator. Kept in one place so
 * every payout moves money exactly the same way.
 */
class EscrowService
{
    /**
     * Pay the creator the net amount held for this kaam.
     *
     * @return string Empty on success, otherwise the reason it could not run.
     */
    public function release(Payment $payment): string
    {
        if ($payment->status !== 'escrow') {
            return 'This payment is not held in escrow any more.';
        }

        if (! $payment->release_requested_at) {
            return 'The brand has not approved this work yet.';
        }

        if (! $payment->creator_id) {
            return 'No creator is assigned to this payment.';
        }

        $campaign = $payment->campaign;
        $creator = $payment->creator;

        DB::transaction(function () use ($payment, $campaign, $creator) {
            $payment->update([
                'status' => 'released',
                'released_at' => now(),
                'released_by' => Auth::id(),
            ]);

            if ($campaign && $campaign->status !== 'completed') {
                $campaign->update(['status' => 'completed']);
            }

            // The public kaam count grows when the money is actually paid.
            $creator?->increment('kaam_count');

            Notification::createFor(
                userId: $payment->creator_id,
                type: 'payment',
                title: 'Payment released: ' . ($campaign->title ?? 'your kaam'),
                body: '₹' . number_format((float) $payment->net) . ' is now in your available balance. You can withdraw it from Payouts.',
                icon: '💸',
                link: '/creator/payouts',
                fromUserId: Auth::id()
            );

            if ($payment->brand_id) {
                Notification::createFor(
                    userId: $payment->brand_id,
                    type: 'payment',
                    title: 'Creator paid for ' . ($campaign->title ?? 'your kaam'),
                    body: 'The platform released ₹' . number_format((float) $payment->net) . ' to the creator. This kaam is now complete.',
                    icon: '✅',
                    link: '/payments',
                    fromUserId: Auth::id()
                );
            }
        });

        return '';
    }
}
