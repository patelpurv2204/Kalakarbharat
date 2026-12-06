<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Models\Notification;
use Illuminate\Console\Command;

class CleanupStaleCampaigns extends Command
{
    protected $signature = 'campaigns:cleanup {--days=30 : Age in days before an unfunded kaam is closed}';

    protected $description = 'Close kaam that was posted but never funded';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $cutoff = now()->subDays($days);

        $campaigns = Campaign::query()
            ->whereNull('funded_at')
            ->where('status', 'open')
            ->where('created_at', '<', $cutoff)
            ->whereDoesntHave('payments', fn ($query) => $query->whereIn('status', ['escrow', 'released']))
            ->with('brand')
            ->get();

        foreach ($campaigns as $campaign) {
            $campaign->update(['status' => 'cancelled']);

            if ($campaign->brand) {
                Notification::createFor(
                    userId: $campaign->brand->id,
                    type: 'campaign',
                    title: 'Kaam closed: ' . $campaign->title,
                    body: 'This kaam stayed unfunded for ' . $days . ' days, so it was closed. Post it again whenever you are ready.',
                    icon: '🗂',
                    link: '/brand/campaigns'
                );
            }
        }

        $this->info('Closed ' . $campaigns->count() . ' stale unfunded kaam.');

        return self::SUCCESS;
    }
}
