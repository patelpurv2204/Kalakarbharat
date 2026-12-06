<?php

namespace App\Console\Commands;

use App\Models\Delivery;
use App\Models\Milestone;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PrivatiseDeliveries extends Command
{
    protected $signature = 'files:privatise {--dry-run : Show what would move without moving it}';

    protected $description = 'Move existing delivery and milestone files from the public disk to the private disk';

    public function handle(): int
    {
        $moved = 0;
        $missing = 0;
        $dryRun = (bool) $this->option('dry-run');

        Delivery::whereNotNull('file_path')->chunkById(200, function ($deliveries) use (&$moved, &$missing, $dryRun) {
            foreach ($deliveries as $delivery) {
                $result = $this->move($delivery->file_path, $dryRun);
                $moved += $result === 1 ? 1 : 0;
                $missing += $result === -1 ? 1 : 0;
            }
        });

        Milestone::whereNotNull('delivery_file')->chunkById(200, function ($milestones) use (&$moved, &$missing, $dryRun) {
            foreach ($milestones as $milestone) {
                $result = $this->move($milestone->delivery_file, $dryRun);
                $moved += $result === 1 ? 1 : 0;
                $missing += $result === -1 ? 1 : 0;
            }
        });

        $this->info(($dryRun ? 'Would move ' : 'Moved ') . $moved . ' file' . ($moved === 1 ? '' : 's') . ' to the private disk.');

        if ($missing > 0) {
            $this->warn($missing . ' file' . ($missing === 1 ? ' was' : 's were') . ' not found on the public disk (already private or deleted).');
        }

        return self::SUCCESS;
    }

    /**
     * 1 = moved, 0 = already private/nothing to do, -1 = public file missing.
     */
    private function move(string $path, bool $dryRun): int
    {
        if (Storage::disk('local')->exists($path)) {
            return 0;
        }

        if (! Storage::disk('public')->exists($path)) {
            return -1;
        }

        if ($dryRun) {
            return 1;
        }

        Storage::disk('local')->put($path, Storage::disk('public')->get($path));
        Storage::disk('public')->delete($path);

        return 1;
    }
}
