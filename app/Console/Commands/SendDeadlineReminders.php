<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Models\Notification;
use Illuminate\Console\Command;

class SendDeadlineReminders extends Command
{
    protected $signature = 'campaigns:deadline-reminders {--days=3 : How many days ahead to warn}';

    protected $description = 'Notify brands and creators about kaam deadlines that are close';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));

        $campaigns = Campaign::query()
            ->whereIn('status', ['open', 'in-progress'])
            ->whereNotNull('deadline')
            ->whereDate('deadline', '>=', today())
            ->whereDate('deadline', '<=', today()->addDays($days))
            ->with('brand')
            ->get();

        $sent = 0;

        foreach ($campaigns as $campaign) {
            $creatorId = $campaign->acceptedApplication()?->creator_id ?? $campaign->claimed_by;
            $when = $campaign->deadline->format('M d, Y');

            if ($creatorId) {
                $sent += $this->remind(
                    (int) $creatorId,
                    $campaign,
                    'Deadline approaching for ' . $campaign->title,
                    'The deadline is ' . $when . '. Upload your latest work so the brand has time to review it.',
                    '/creator/projects',
                    '⏰'
                );
            }

            if ($campaign->brand) {
                $sent += $this->remind(
                    $campaign->brand->id,
                    $campaign,
                    'Deadline approaching for ' . $campaign->title,
                    'The deadline is ' . $when . '. Check the creator\'s progress or extend the deadline if needed.',
                    '/brand/dashboard',
                    '⏰'
                );
            }
        }

        $this->info('Sent ' . $sent . ' deadline reminder' . ($sent === 1 ? '.' : 's.'));

        return self::SUCCESS;
    }

    private function remind(int $userId, Campaign $campaign, string $title, string $body, string $link, string $icon): int
    {
        $alreadySent = Notification::query()
            ->where('user_id', $userId)
            ->where('type', 'deadline')
            ->where('title', $title)
            ->where('created_at', '>=', now()->startOfDay())
            ->exists();

        if ($alreadySent) {
            return 0;
        }

        Notification::createFor(
            userId: $userId,
            type: 'deadline',
            title: $title,
            body: $body,
            icon: $icon,
            link: $link
        );

        return 1;
    }
}
