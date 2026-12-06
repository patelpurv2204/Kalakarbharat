<?php

namespace App\Mail;

class CampaignFundedMail extends PlatformMail
{
    public function __construct(string $brandName, string $campaignTitle, float $amount)
    {
        parent::__construct(
            headline: 'Budget secured for ' . $campaignTitle,
            bodyText: '₹' . number_format($amount) . ' is held in escrow by the platform. The kaam is now live for creators and is only paid out after you approve the finished work.',
            actionUrl: url('/payments'),
            recipientName: $brandName,
        );
    }
}
