<?php

namespace App\Mail;

class PayoutPaidMail extends PlatformMail
{
    public function __construct(string $creatorName, float $amount, ?string $reference = null)
    {
        parent::__construct(
            headline: 'Withdrawal sent',
            bodyText: '₹'.number_format($amount).' has been sent to you.'
                .($reference ? ' Transfer reference: '.$reference.'.' : ''),
            actionUrl: url('/creator/payouts'),
            recipientName: $creatorName,
        );
    }
}
