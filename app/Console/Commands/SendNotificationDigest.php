<?php

namespace App\Console\Commands;

use App\Mail\NotificationDigestMail;
use App\Models\Notification;
use App\Models\User;
use App\Support\Mailer;
use Illuminate\Console\Command;

class SendNotificationDigest extends Command
{
    protected $signature = 'notifications:digest';

    protected $description = 'Email each opted-in person one summary of their unread notifications';

    public function handle(): int
    {
        $sent = 0;

        User::query()
            ->where('digest_opt_in', true)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->chunkById(200, function ($users) use (&$sent) {
                foreach ($users as $user) {
                    $unread = Notification::forUser($user->id)->unread()->latest()->limit(10)->get();

                    if ($unread->isEmpty()) {
                        continue;
                    }

                    $highlights = $unread->take(5)->pluck('title')->implode('; ');

                    Mailer::deliver($user, new NotificationDigestMail(
                        $user->name,
                        $user->unreadNotificationCount(),
                        $highlights
                    ));

                    $sent++;
                }
            });

        $this->info('Sent '.$sent.' notification digest'.($sent === 1 ? '.' : 's.'));

        return self::SUCCESS;
    }
}
