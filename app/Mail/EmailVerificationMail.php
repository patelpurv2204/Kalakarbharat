<?php

namespace App\Mail;

class EmailVerificationMail extends PlatformMail
{
    public function __construct(string $name, string $verifyUrl, int $linkMinutes = 60)
    {
        $validFor = $linkMinutes >= 120
            ? rtrim(rtrim(number_format($linkMinutes / 60, 1), '0'), '.').' hours'
            : $linkMinutes.' minutes';

        parent::__construct(
            headline: 'Verify your email address',
            bodyText: 'Confirm this email to unlock posting kaam, applying, funding and withdrawals. This link expires in '.$validFor.'.',
            actionUrl: $verifyUrl,
            recipientName: $name,
        );
    }
}
