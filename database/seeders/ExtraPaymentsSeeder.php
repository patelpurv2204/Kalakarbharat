<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExtraPaymentsSeeder extends Seeder
{
    public function run(): void
    {
        $creators = User::where('role', 'creator')->get();
        $brands = User::where('role', 'brand')->get();
        $campaigns = Campaign::all();

        // campaign index, creator index, brand index, amount, status, paid at
        $rows = [
            [1, 4, 0, 30000, 'escrow', null],
            [1, 1, 0, 18000, 'released', '2024-11-05'],
            [3, 0, 1, 12000, 'pending', null],
            [2, 2, 1, 40000, 'released', '2024-12-18'],
        ];

        $feePercent = (int) config('razorpay.fee_percent', 20);

        foreach ($rows as [$campaignIdx, $creatorIdx, $brandIdx, $amount, $status, $paidAt]) {
            Payment::create([
                'campaign_id' => $campaigns[$campaignIdx]->id,
                'creator_id' => $creators[$creatorIdx]->id,
                'brand_id' => $brands[$brandIdx]->id,
                'amount' => $amount,
                'fee' => round($amount * $feePercent / 100, 2),
                'net' => round($amount * (1 - $feePercent / 100), 2),
                'status' => $status,
                'paid_at' => $paidAt,
            ]);
        }

        $this->command->info('Extra payments seeded: ' . Payment::count() . ' total.');
    }
}
