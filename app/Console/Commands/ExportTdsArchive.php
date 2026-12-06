<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * One-off safety net before the tds_amount / net_amount columns are dropped.
 *
 * Writes every paid withdrawal's historical TDS figures to a timestamped CSV
 * so the numbers can still be reconciled with the old tax filings.
 */
class ExportTdsArchive extends Command
{
    protected $signature = 'payouts:export-tds-archive';

    protected $description = 'Archive historical TDS columns from paid withdrawals to storage/app/archives';

    public function handle(): int
    {
        if (! Schema::hasColumn('payout_requests', 'tds_amount')) {
            $this->warn('No tds_amount column exists any more — nothing to archive.');

            return self::SUCCESS;
        }

        $rows = DB::table('payout_requests')
            ->where('status', 'paid')
            ->orderBy('id')
            ->get([
                'id', 'user_id', 'amount', 'tds_amount', 'net_amount',
                'status', 'reference', 'created_at', 'processed_at',
            ]);

        $path = storage_path('app/archives/tds-archive-'.now()->format('Y-m-d-His').'.csv');

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $handle = fopen($path, 'w');

        fputcsv($handle, [
            'payout_request_id', 'user_id', 'gross_amount', 'tds_amount',
            'net_amount', 'status', 'reference', 'requested_at', 'processed_at',
        ]);

        foreach ($rows as $row) {
            fputcsv($handle, [
                $row->id,
                $row->user_id,
                $row->amount,
                $row->tds_amount,
                $row->net_amount,
                $row->status,
                $row->reference,
                $row->created_at,
                $row->processed_at,
            ]);
        }

        fclose($handle);

        $this->info('Archived '.$rows->count().' paid withdrawal(s) to '.$path);

        $this->table(
            ['Paid requests', 'Total TDS', 'Total net'],
            [[
                $rows->count(),
                number_format((float) $rows->sum('tds_amount'), 2),
                number_format((float) $rows->sum('net_amount'), 2),
            ]]
        );

        return self::SUCCESS;
    }
}
