<?php

namespace App\Mail;

class NotificationDigestMail extends PlatformMail
{
    public function __construct(string $name, int $unread, string $highlights)
    {
        parent::__construct(
            headline: 'Your KalakarBharat digest',
            bodyText: 'You have ' . $unread . ' unread update' . ($unread === 1 ? '' : 's') . '. '
                . ($highlights !== '' ? 'Latest: ' . $highlights . '.' : 'Open the app to catch up.'),
            actionUrl: url('/notifications'),
            recipientName: $name,
        );
    }
}
