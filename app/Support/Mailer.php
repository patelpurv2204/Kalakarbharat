<?php

namespace App\Support;

use App\Mail\PlatformMail;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Email delivery that can never break a workflow: failures are logged and the
 * in-app notification is always kept. All mail is queued so a slow SMTP
 * server never delays a page load.
 */
class Mailer
{
    public static function notify(?User $user, string $title, ?string $body = null, ?string $link = null): void
    {
        if (! $user || ! filled($user->email)) {
            return;
        }

        // Platform staff coordinate in the admin panel; skip their inboxes so
        // a busy day does not flood the team with internal mail.
        if ($user->isAdmin()) {
            return;
        }

        self::deliver($user, new PlatformMail(
            headline: $title,
            bodyText: $body,
            actionUrl: $link ? url($link) : null,
            recipientName: $user->name,
        ));
    }

    /**
     * Queue one transactional email. Any transport problem is reported and
     * swallowed so the money or workflow action that triggered it still runs.
     */
    public static function deliver(?User $user, Mailable $mailable): void
    {
        if (! $user || ! filled($user->email)) {
            return;
        }

        $mailer = (string) config('mail.default');

        if ($mailer === '' || $mailer === 'null') {
            return;
        }

        try {
            Mail::to($user->email)->queue($mailable);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
