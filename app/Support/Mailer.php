<?php

namespace App\Support;

use App\Mail\PlatformMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Email delivery that can never break a workflow: failures are logged and the
 * in-app notification is always kept.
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

        // Tests assert notifications, never mail delivery.
        if (app()->runningUnitTests()) {
            return;
        }

        $mailer = (string) config('mail.default');

        if ($mailer === '' || $mailer === 'array') {
            return;
        }

        $actionUrl = $link ? url($link) : null;

        try {
            Mail::to($user->email)->send(new PlatformMail(
                headline: $title,
                bodyText: $body,
                actionUrl: $actionUrl,
                recipientName: $user->name,
            ));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
