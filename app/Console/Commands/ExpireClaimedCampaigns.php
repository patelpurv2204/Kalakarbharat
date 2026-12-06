<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use Illuminate\Console\Command;

class ExpireClaimedCampaigns extends Command
{
    protected $signature = 'campaigns:expire-claims';

    protected $description = 'Reopen kaam whose one-hour proposal window lapsed without a brand answer';

    public function handle(): int
    {
        $released = Campaign::releaseExpiredClaims();

        $this->info($released === 1 ? 'Reopened 1 kaam.' : 'Reopened ' . $released . ' kaam.');

        return self::SUCCESS;
    }
}
