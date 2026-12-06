<?php

namespace App\Mail;

class ApplicationReceivedMail extends PlatformMail
{
    public function __construct(string $brandName, string $creatorName, string $campaignTitle, float $proposed)
    {
        parent::__construct(
            headline: $creatorName . ' applied to ' . $campaignTitle,
            bodyText: 'A proposal for ₹' . number_format($proposed) . ' is waiting for your answer. The first proposal holds the kaam for one hour.',
            actionUrl: url('/brand/applicants'),
            recipientName: $brandName,
        );
    }
}
