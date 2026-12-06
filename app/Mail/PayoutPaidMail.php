<?php

namespace App\Mail;

class PayoutPaidMail extends PlatformMail
{
    public function __construct(string $creatorName, float $net, ?string $reference = null, float $tds = 0)
    {
        parent::__construct(
            headline: 'Withdrawal sent',
            bodyText: '₹' . number_format($net) . ' has been sent to you.'
                . ($tds > 0 ? ' ₹' . number_format($tds) . ' TDS was deducted under section 194J.' : '')
                . ($reference ? ' Transfer reference: ' . $reference . '.' : ''),
            actionUrl: url('/creator/payouts'),
            recipientName: $creatorName,
        );
    }
}
