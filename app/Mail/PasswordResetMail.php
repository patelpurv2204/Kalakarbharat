<?php

namespace App\Mail;

class PasswordResetMail extends PlatformMail
{
    public function __construct(string $name, string $resetUrl)
    {
        parent::__construct(
            headline: 'Reset your password',
            bodyText: 'Use the button below to choose a new password. If you did not ask for this, you can ignore this email. The link expires in 60 minutes.',
            actionUrl: $resetUrl,
            recipientName: $name,
        );
    }
}
