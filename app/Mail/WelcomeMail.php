<?php

namespace App\Mail;

class WelcomeMail extends PlatformMail
{
    public function __construct(string $name, string $email, bool $isBrand)
    {
        parent::__construct(
            headline: 'Welcome to KalakarBharat',
            bodyText: $isBrand
                ? 'Your brand account is ready. Post your first kaam, fund it, and hire a creator from the proposals you receive.'
                : 'Your creator account is ready. Complete your card, browse funded kaam and send your first proposal.',
            actionUrl: url($isBrand ? '/brand/dashboard' : '/creator/dashboard'),
            recipientName: $name,
        );
    }
}
