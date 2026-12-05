<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PayoutRequest;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Printable invoice for money a brand paid into escrow.
     */
    public function invoice(Payment $payment)
    {
        $user = Auth::user();

        $allowed = $user->isAdmin()
            || (int) $payment->brand_id === (int) $user->id
            || (int) $payment->creator_id === (int) $user->id;

        abort_unless($allowed, 403, 'This invoice belongs to someone else.');

        $payment->load('campaign', 'brand', 'creator');

        // The platform fee sits inside the amount the brand paid, so split the
        // GST out of it for the invoice lines.
        $fee = round((float) $payment->fee, 2);
        $baseFee = round($fee / 1.18, 2);
        $gst = round($fee - $baseFee, 2);

        return view('pages.shared.invoice', compact('payment', 'user', 'baseFee', 'gst'));
    }

    /**
     * Printable receipt for a completed creator withdrawal.
     */
    public function receipt(PayoutRequest $payoutRequest)
    {
        $user = Auth::user();

        abort_unless(
            $user->isAdmin() || (int) $payoutRequest->user_id === (int) $user->id,
            403,
            'This receipt belongs to someone else.'
        );

        $payoutRequest->load('user', 'processedBy');

        return view('pages.shared.receipt', compact('payoutRequest', 'user'));
    }
}
