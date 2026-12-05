<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * One small transactional email for every in-app notification, so people who
 * are not logged in still hear about applications, approvals and payouts.
 */
class PlatformMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $headline,
        public ?string $bodyText = null,
        public ?string $actionUrl = null,
        public ?string $recipientName = null,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->headline);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.platform');
    }
}
