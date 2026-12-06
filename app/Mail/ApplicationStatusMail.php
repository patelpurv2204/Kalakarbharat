<?php

namespace App\Mail;

class ApplicationStatusMail extends PlatformMail
{
    public function __construct(string $creatorName, string $campaignTitle, bool $accepted)
    {
        parent::__construct(
            headline: $accepted
                ? 'You were hired for ' . $campaignTitle
                : 'Your application for ' . $campaignTitle . ' was not selected',
            bodyText: $accepted
                ? 'The brand wants to work with you. Open your projects to see milestones and message the brand.'
                : 'The brand picked another creator for this kaam. More funded kaam is waiting for you.',
            actionUrl: url($accepted ? '/creator/projects' : '/campaigns'),
            recipientName: $creatorName,
        );
    }
}
