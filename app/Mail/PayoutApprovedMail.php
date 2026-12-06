<?php

namespace App\Mail;

class PayoutApprovedMail extends PlatformMail
{
    public function __construct(string $creatorName, float $amount)
    {
        parent::__construct(
            headline: 'Withdrawal approved',
            bodyText: 'Your ₹' . number_format($amount) . ' withdrawal was approved and will be transferred to your saved UPI/bank details shortly.',
            actionUrl: url('/creator/payouts'),
            recipientName: $creatorName,
        );
    }
}
