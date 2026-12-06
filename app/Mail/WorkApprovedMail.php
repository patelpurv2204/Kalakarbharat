<?php

namespace App\Mail;

class WorkApprovedMail extends PlatformMail
{
    public function __construct(string $creatorName, string $campaignTitle, float $net)
    {
        parent::__construct(
            headline: 'Work approved for ' . $campaignTitle,
            bodyText: 'The brand approved your work. ₹' . number_format($net) . ' is queued for release to your KalakarBharat balance.',
            actionUrl: url('/payments'),
            recipientName: $creatorName,
        );
    }
}
