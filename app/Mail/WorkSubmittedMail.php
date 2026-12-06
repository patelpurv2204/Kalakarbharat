<?php

namespace App\Mail;

class WorkSubmittedMail extends PlatformMail
{
    public function __construct(string $brandName, string $creatorName, string $campaignTitle)
    {
        parent::__construct(
            headline: $creatorName . ' submitted work for ' . $campaignTitle,
            bodyText: 'The latest delivery is ready to review. Open the kaam to download the files, review milestones or approve the finished work.',
            actionUrl: url('/brand/campaigns'),
            recipientName: $brandName,
        );
    }
}
