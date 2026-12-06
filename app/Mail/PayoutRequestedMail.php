<?php

namespace App\Mail;

class PayoutRequestedMail extends PlatformMail
{
    public function __construct(string $creatorName, float $amount)
    {
        parent::__construct(
            headline: 'Withdrawal request received',
            bodyText: 'Your ₹' . number_format($amount) . ' withdrawal is queued for review. The platform will transfer it to your saved payout details and email you when it is sent.',
            actionUrl: url('/creator/payouts'),
            recipientName: $creatorName,
        );
    }
}
