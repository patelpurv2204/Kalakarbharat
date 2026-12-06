<?php

namespace App\Mail;

class EmailVerificationMail extends PlatformMail
{
    public function __construct(string $name, string $verifyUrl)
    {
        parent::__construct(
            headline: 'Verify your email address',
            bodyText: 'Confirm this email to unlock posting kaam, applying, funding and withdrawals. This link expires in 60 minutes.',
            actionUrl: $verifyUrl,
            recipientName: $name,
        );
    }
}
