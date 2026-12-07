<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// A proposal only holds a kaam for one hour; reopen it as soon as that lapses.
Schedule::command('campaigns:expire-claims')->everyFiveMinutes()->withoutOverlapping();

// Warn both sides three days before the deadline (09:00 server time).
Schedule::command('campaigns:deadline-reminders --days=3')->dailyAt('09:00')->withoutOverlapping();

// One morning summary for people who opted into the digest.
Schedule::command('notifications:digest')->dailyAt('08:00')->withoutOverlapping();

// Read notifications are kept for 90 days, then pruned.
Schedule::command('notifications:prune-read --days=90')->dailyAt('03:00')->withoutOverlapping();

// Post-and-forget kaam that was never funded is closed after 30 days.
Schedule::command('campaigns:cleanup --days=30')->dailyAt('02:00')->withoutOverlapping();

// On shared hosting, one cron entry runs the whole schedule:
//   * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
