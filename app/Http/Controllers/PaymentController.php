<?php

namespace App\Http\Controllers;

use App\Mail\CampaignFundedMail;
use App\Mail\WorkApprovedMail;
use App\Models\Application;
use App\Models\Campaign;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PaymentTopup;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Create a Razorpay order for a campaign's escrow payment.
     * The brand pays the full budget to the platform; the kaam only becomes
     * visible to creators once that payment is verified.
     */
    public function createOrder(Request $request, Campaign $campaign)
    {
        $user = Auth::user();

        if ($campaign->brand_id !== $user->id) {
            abort(403, 'Only the campaign owner can fund it.');
        }

        if ($error = $this->gatewayConfigError()) {
            return back()->withErrors(['pay' => $error]);
        }

        // Already funded?
        $existing = Payment::where('campaign_id', $campaign->id)
            ->whereIn('status', ['escrow', 'released'])
            ->exists();
        if ($existing) {
            return back()->with('info', 'This kaam is already funded.');
        }

        $feePercent = (int) config('razorpay.fee_percent', 20);
        $amount = round((float) $campaign->budget, 2);

        if ($amount < 1) {
            return back()->withErrors(['pay' => 'Set a budget of at least ₹1 before funding this kaam.']);
        }

        // Brand pays first — a creator is assigned later, so creator_id can
        // be empty at this point.
        $payment = Payment::where('campaign_id', $campaign->id)
            ->where('status', 'pending')
            ->latest()
            ->first() ?? new Payment();

        $payment->fill([
            'campaign_id' => $campaign->id,
            'brand_id' => $user->id,
            'creator_id' => $payment->creator_id ?? $this->assignedCreatorId($campaign),
            'amount' => $amount,
            'fee' => round($amount * $feePercent / 100, 2),
            'net' => round($amount * (1 - $feePercent / 100), 2),
            'status' => 'pending',
        ]);

        // 1. Create the order in Razorpay
        try {
            $response = $this->gateway()->post('https://api.razorpay.com/v1/orders', [
                'amount' => (int) round($amount * 100),
                'currency' => config('razorpay.currency', 'INR'),
                'receipt' => 'kaam-' . $campaign->id . '-' . now()->timestamp,
                // Without this the money can stay merely authorised instead of
                // actually captured into the platform account.
                'payment_capture' => 1,
                'notes' => [
                    'campaign_id' => (string) $campaign->id,
                    'brand_id' => (string) $user->id,
                ],
            ]);
        } catch (ConnectionException $e) {
            Log::error('Razorpay connection failed', [
                'campaign' => $campaign->id,
                'error' => $e->getMessage(),
            ]);

            $message = 'Could not reach Razorpay. Check your internet connection and try again.';

            if (config('app.debug')) {
                $message .= ' (' . mb_substr($e->getMessage(), 0, 180) . ')';
            }

            return back()->withErrors(['pay' => $message]);
        }

        if ($response->failed()) {
            Log::error('Razorpay order failed', [
                'campaign' => $campaign->id,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            $reason = $response->json('error.description')
                ?? $response->json('error.reason')
                ?? null;

            $message = match (true) {
                $response->status() === 401 => 'Razorpay rejected the API keys. Check RAZORPAY_KEY_ID / RAZORPAY_KEY_SECRET (test keys only work in test mode).',
                $response->status() === 400 => 'Razorpay could not create the order' . ($reason ? ': ' . $reason : '.'),
                default => 'The payment gateway is unavailable right now. Please try again in a moment.',
            };

            return back()->withErrors(['pay' => $message]);
        }

        $orderId = $response->json('id');

        if (! is_string($orderId) || $orderId === '') {
            Log::error('Razorpay order missing id', ['body' => $response->json()]);

            return back()->withErrors(['pay' => 'Razorpay did not return an order id. Please try again.']);
        }

        // 2. Record the payment intent (not yet paid)
        $payment->razorpay_order_id = $orderId;
        $payment->save();

        // 3. Hand off to checkout
        return $this->checkout($campaign, $payment, $user, $feePercent);
    }

    /**
     * Collect the remaining money after the brand hires a creator whose
     * proposed rate is higher than the budget already held in escrow.
     */
    public function createTopUpOrder(Request $request, Campaign $campaign)
    {
        $user = Auth::user();

        if ($campaign->brand_id !== $user->id) {
            abort(403, 'Only the campaign owner can pay the agreed balance.');
        }

        if (! $campaign->isFunded()) {
            return back()->withErrors(['pay' => 'Fund this kaam first — the agreed balance is collected on top of the escrow.']);
        }

        $due = $campaign->topUpDue();

        if ($due < 1) {
            return back()->with('info', 'This kaam is already fully funded at the agreed rate.');
        }

        if ($error = $this->gatewayConfigError()) {
            return back()->withErrors(['pay' => $error]);
        }

        $feePercent = (int) config('razorpay.fee_percent', 20);

        $topUp = PaymentTopup::where('campaign_id', $campaign->id)
            ->where('status', 'pending')
            ->latest()
            ->first() ?? new PaymentTopup();

        $topUp->fill([
            'campaign_id' => $campaign->id,
            'brand_id' => $user->id,
            'application_id' => $campaign->acceptedApplication()?->id,
            'amount' => $due,
            'fee' => round($due * $feePercent / 100, 2),
            'net' => round($due * (1 - $feePercent / 100), 2),
            'status' => 'pending',
        ]);

        try {
            $response = $this->gateway()->post('https://api.razorpay.com/v1/orders', [
                'amount' => (int) round($due * 100),
                'currency' => config('razorpay.currency', 'INR'),
                'receipt' => 'topup-' . $campaign->id . '-' . now()->timestamp,
                'payment_capture' => 1,
                'notes' => [
                    'campaign_id' => (string) $campaign->id,
                    'brand_id' => (string) $user->id,
                    'type' => 'agreed_balance',
                ],
            ]);
        } catch (ConnectionException $e) {
            Log::error('Razorpay top-up connection failed', [
                'campaign' => $campaign->id,
                'error' => $e->getMessage(),
            ]);

            $message = 'Could not reach Razorpay. Check your internet connection and try again.';

            if (config('app.debug')) {
                $message .= ' (' . mb_substr($e->getMessage(), 0, 180) . ')';
            }

            return back()->withErrors(['pay' => $message]);
        }

        if ($response->failed()) {
            Log::error('Razorpay top-up order failed', [
                'campaign' => $campaign->id,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            $reason = $response->json('error.description')
                ?? $response->json('error.reason')
                ?? null;

            $message = match (true) {
                $response->status() === 401 => 'Razorpay rejected the API keys. Check RAZORPAY_KEY_ID / RAZORPAY_KEY_SECRET (test keys only work in test mode).',
                $response->status() === 400 => 'Razorpay could not create the order' . ($reason ? ': ' . $reason : '.'),
                default => 'The payment gateway is unavailable right now. Please try again in a moment.',
            };

            return back()->withErrors(['pay' => $message]);
        }

        $orderId = $response->json('id');

        if (! is_string($orderId) || $orderId === '') {
            Log::error('Razorpay top-up order missing id', ['body' => $response->json()]);

            return back()->withErrors(['pay' => 'Razorpay did not return an order id. Please try again.']);
        }

        $topUp->razorpay_order_id = $orderId;
        $topUp->save();

        return view('pages.shared.topup-checkout', [
            'campaign' => $campaign,
            'topUp' => $topUp,
            'order' => [
                'id' => $topUp->razorpay_order_id,
                'amount' => (int) round((float) $topUp->amount * 100),
                'currency' => config('razorpay.currency', 'INR'),
            ],
            'keyId' => trim((string) config('razorpay.key_id')),
            'feePercent' => $feePercent,
            'user' => $user,
        ]);
    }

    /**
     * Verify the Razorpay checkout response, hold the money in escrow and
     * publish the kaam to creators.
     */
    public function verify(Request $request)
    {
        $user = Auth::user();

        if (! trim((string) config('razorpay.key_secret'))) {
            return redirect()->route('payments')
                ->withErrors(['pay' => 'Razorpay is not configured yet. Add RAZORPAY_KEY_SECRET to .env.']);
        }

        $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'campaign_id' => 'required|exists:campaigns,id',
        ]);

        // HMAC-SHA256 signature check — proves the payment is genuine
        $expected = hash_hmac(
            'sha256',
            $request->razorpay_order_id . '|' . $request->razorpay_payment_id,
            trim((string) config('razorpay.key_secret'))
        );

        if (! hash_equals($expected, (string) $request->razorpay_signature)) {
            Log::warning('Razorpay signature mismatch', ['order' => $request->razorpay_order_id]);

            return redirect()
                ->route('payments')
                ->withErrors(['pay' => 'Payment verification failed. If money was deducted, contact support with payment id ' . $request->razorpay_payment_id . '.']);
        }

        $payment = Payment::where('razorpay_order_id', $request->razorpay_order_id)
            ->where('brand_id', $user->id)
            ->first();

        // The agreed-balance top-up lives in its own table so payout totals
        // never double-count the same campaign.
        $topUp = $payment ? null : PaymentTopup::where('razorpay_order_id', $request->razorpay_order_id)
            ->where('brand_id', $user->id)
            ->first();

        // The order may have been replaced by a newer checkout attempt.
        if (! $payment && ! $topUp) {
            Log::warning('Razorpay verify: unknown order', [
                'order' => $request->razorpay_order_id,
                'user' => $user->id,
            ]);

            return redirect()
                ->route('payments')
                ->withErrors(['pay' => 'We could not match this payment to your order. If money was deducted, keep payment id ' . $request->razorpay_payment_id . ' and contact support.']);
        }

        $order = $payment ?? $topUp;

        // The browser-supplied campaign must match the payment being confirmed.
        if ((int) $request->campaign_id !== (int) $order->campaign_id) {
            Log::warning('Razorpay campaign mismatch', [
                'order' => $request->razorpay_order_id,
                'expected' => $order->campaign_id,
                'received' => $request->campaign_id,
            ]);

            return redirect()
                ->route('payments')
                ->withErrors(['pay' => 'Payment verification failed: this payment belongs to a different kaam.']);
        }

        if (! $order->campaign) {
            return redirect()
                ->route('payments')
                ->withErrors(['pay' => 'The kaam for this payment no longer exists. Contact support with payment id ' . $request->razorpay_payment_id . '.']);
        }

        // Safe to re-submit: never double-count a payment.
        $alreadySettled = $payment
            ? in_array($payment->status, ['escrow', 'released'], true)
            : $topUp->isPaid();

        if ($alreadySettled) {
            return redirect()
                ->route('payments')
                ->with('success', 'Payment already confirmed. The funds are held by the platform.');
        }

        if ($payment) {
            $this->markFunded(
                $payment,
                (string) $request->razorpay_payment_id,
                (string) $request->razorpay_signature
            );

            return redirect()
                ->route('payments')
                ->with('success', 'Payment received! The kaam is now live and the funds are held by the platform.');
        }

        $this->markTopUpPaid(
            $topUp,
            (string) $request->razorpay_payment_id,
            (string) $request->razorpay_signature
        );

        return redirect()
            ->route('payments')
            ->with('success', '₹' . number_format((float) $topUp->amount) . ' received and added to the escrow for this kaam.');
    }

    /**
     * Razorpay webhook — the server-side safety net. If the brand pays but the
     * browser never returns (closed tab, lost connection), Razorpay still tells
     * us about the captured payment and the kaam gets funded.
     *
     * Configure the URL /razorpay/webhook in the Razorpay dashboard and put the
     * webhook secret in RAZORPAY_WEBHOOK_SECRET.
     */
    public function webhook(Request $request): JsonResponse
    {
        $secret = trim((string) config('razorpay.webhook_secret'));

        if ($secret === '') {
            return response()->json(['status' => 'webhook secret not configured'], 404);
        }

        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        if ($signature === '' || ! hash_equals($expected, $signature)) {
            Log::warning('Razorpay webhook signature mismatch');

            return response()->json(['status' => 'invalid signature'], 400);
        }

        $event = (string) $request->input('event');

        if (! in_array($event, ['payment.captured', 'order.paid'], true)) {
            return response()->json(['status' => 'ignored']);
        }

        $entity = (array) $request->input('payload.payment.entity', []);
        $orderId = $entity['order_id'] ?? null;
        $paymentId = $entity['id'] ?? null;

        if (! is_string($orderId) || $orderId === '') {
            return response()->json(['status' => 'ignored']);
        }

        $payment = Payment::where('razorpay_order_id', $orderId)->first();

        if (! $payment) {
            $topUp = PaymentTopup::where('razorpay_order_id', $orderId)->first();

            if ($topUp) {
                if (! $topUp->isPaid()) {
                    $this->markTopUpPaid($topUp, is_string($paymentId) ? $paymentId : null);
                }

                return response()->json(['status' => 'ok']);
            }

            Log::warning('Razorpay webhook: unknown order', ['order' => $orderId]);

            return response()->json(['status' => 'ignored']);
        }

        if (in_array($payment->status, ['escrow', 'released'], true)) {
            return response()->json(['status' => 'already processed']);
        }

        $this->markFunded($payment, is_string($paymentId) ? $paymentId : null);

        return response()->json(['status' => 'ok']);
    }

    /**
     * Brand signs off on the finished work. This queues the escrow payment
     * for the platform to release to the creator.
     */
    public function approveWork(Campaign $campaign)
    {
        $user = Auth::user();

        if ($campaign->brand_id !== $user->id) {
            abort(403, 'Only the campaign owner can approve the work.');
        }

        $payment = $campaign->escrowPayment();

        if (! $payment) {
            return back()->withErrors(['pay' => 'Fund this kaam before approving the work.']);
        }

        // The creator cannot be paid the agreed rate until the brand has paid
        // the balance above the originally funded budget.
        $due = $campaign->topUpDue();

        if ($due > 0) {
            return back()->withErrors([
                'pay' => 'Pay the remaining ₹' . number_format($due) . ' agreed with the creator before approving the work.',
            ]);
        }

        if (! $this->assignedCreatorId($campaign)) {
            return back()->withErrors(['pay' => 'Accept a creator before approving the work.']);
        }

        if ($payment->release_requested_at) {
            return back()->with('info', 'Work already approved. The platform will release the payment shortly.');
        }

        $campaign->forceFill(['work_approved_at' => now()])->save();

        $payment->update([
            'creator_id' => $payment->creator_id ?? $this->assignedCreatorId($campaign),
            'release_requested_at' => now(),
        ]);

        // Notify the creator and the platform team.
        Notification::createFor(
            userId: $payment->creator_id,
            type: 'payment',
            title: 'Work approved for ' . $campaign->title,
            body: 'The brand approved your work. The platform will release ₹' . number_format((float) $payment->net) . ' to you.',
            icon: '✅',
            link: '/payments',
            fromUserId: $user->id
        );

        if ($payment->creator) {
            \App\Support\Mailer::deliver($payment->creator, new WorkApprovedMail(
                $payment->creator->name,
                $campaign->title,
                (float) $payment->net
            ));
        }

        foreach (User::where('role', 'admin')->get() as $admin) {
            Notification::createFor(
                userId: $admin->id,
                type: 'payment',
                title: 'Payout ready to release: ' . $campaign->title,
                body: 'The brand approved the work. ₹' . number_format((float) $payment->net) . ' is waiting to be released to the creator.',
                icon: '💸',
                link: '/admin/payouts',
                fromUserId: $user->id
            );
        }

        return back()->with('success', 'Work approved. The platform will release the payment to the creator.');
    }

    /**
     * Move a verified, captured payment into escrow and publish the kaam.
     */
    private function markFunded(Payment $payment, ?string $paymentId = null, ?string $signature = null): void
    {
        $campaign = $payment->campaign;

        if (! $campaign) {
            return;
        }

        $payment->update([
            'status' => 'escrow',          // platform holds the money for the creator
            'creator_id' => $payment->creator_id ?? $this->assignedCreatorId($campaign),
            'razorpay_payment_id' => $paymentId ?? $payment->razorpay_payment_id,
            'razorpay_signature' => $signature ?? $payment->razorpay_signature,
            'paid_at' => now(),
        ]);

        // Full budget received — the kaam goes live for creators.
        if (! $campaign->isFunded()) {
            $campaign->forceFill(['funded_at' => now()])->save();

            if ($campaign->brand) {
                \App\Support\Mailer::deliver($campaign->brand, new CampaignFundedMail(
                    $campaign->brand->name,
                    $campaign->title,
                    (float) $payment->amount
                ));
            }
        }

        // Notify the assigned creator, if one was already accepted.
        if ($payment->creator_id) {
            Notification::createFor(
                userId: $payment->creator_id,
                type: 'payment',
                title: 'Payment funded for ' . $campaign->title,
                body: '₹' . number_format((float) $payment->net) . ' is now secured in escrow for you.',
                icon: '💰',
                link: '/payments',
                fromUserId: $payment->brand_id
            );
        }
    }

    /**
     * Fold a paid top-up into the campaign's escrow so the creator is paid
     * the full agreed rate from a single payment row.
     */
    private function markTopUpPaid(PaymentTopup $topUp, ?string $paymentId = null, ?string $signature = null): void
    {
        $campaign = $topUp->campaign;

        if (! $campaign) {
            return;
        }

        $escrow = $campaign->escrowPayment();

        DB::transaction(function () use ($topUp, $escrow, $paymentId, $signature, $campaign) {
            if ($escrow) {
                $escrow->update([
                    'amount' => round((float) $escrow->amount + (float) $topUp->amount, 2),
                    'fee' => round((float) $escrow->fee + (float) $topUp->fee, 2),
                    'net' => round((float) $escrow->net + (float) $topUp->net, 2),
                ]);
            }

            $topUp->update([
                'status' => 'paid',
                'razorpay_payment_id' => $paymentId ?? $topUp->razorpay_payment_id,
                'razorpay_signature' => $signature ?? $topUp->razorpay_signature,
                'paid_at' => now(),
            ]);

            Notification::createFor(
                userId: $campaign->brand_id,
                type: 'payment',
                title: 'Agreed balance paid for ' . $campaign->title,
                body: '₹' . number_format((float) $topUp->amount) . ' was added to the escrow, so the creator is fully funded at the agreed rate.',
                icon: '💰',
                link: '/payments',
                fromUserId: $topUp->brand_id
            );
        });
    }

    /**
     * Shared gateway configuration check for both escrow and top-up orders.
     */
    private function gatewayConfigError(): ?string
    {
        $keyId = trim((string) config('razorpay.key_id'));
        $keySecret = trim((string) config('razorpay.key_secret'));

        if ($keyId === '' || $keySecret === '') {
            return 'Razorpay is not configured yet. Add RAZORPAY_KEY_ID and RAZORPAY_KEY_SECRET to .env, then run php artisan config:clear.';
        }

        if (! str_starts_with($keyId, 'rzp_')) {
            return 'RAZORPAY_KEY_ID must start with rzp_test_ (test mode) or rzp_live_ (live mode).';
        }

        return null;
    }

    private function checkout(Campaign $campaign, Payment $payment, $user, int $feePercent)
    {
        return view('pages.shared.checkout', [
            'campaign' => $campaign,
            'order' => [
                'id' => $payment->razorpay_order_id,
                'amount' => (int) round((float) $payment->amount * 100),
                'currency' => config('razorpay.currency', 'INR'),
            ],
            'keyId' => trim((string) config('razorpay.key_id')),
            'feePercent' => $feePercent,
            'user' => $user,
        ]);
    }

    /**
     * Authenticated HTTP client for the Razorpay API.
     */
    private function gateway(): PendingRequest
    {
        $request = Http::withBasicAuth(
            trim((string) config('razorpay.key_id')),
            trim((string) config('razorpay.key_secret'))
        )
            ->acceptJson()
            ->asJson()
            ->connectTimeout(10)
            ->timeout(20);

        // Some local Windows PHP setups have no CA bundle; allow opting out
        // of TLS verification for development only.
        if (! config('razorpay.verify_ssl', true)) {
            $request = $request->withoutVerifying();
        }

        return $request;
    }

    /**
     * Resolve the assigned (accepted) creator for a campaign, if any.
     */
    private function assignedCreatorId(Campaign $campaign): ?int
    {
        return Application::where('campaign_id', $campaign->id)
            ->where('status', 'accepted')
            ->value('creator_id');
    }
}
