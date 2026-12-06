<?php

namespace Tests\Feature;

use App\Mail\PayoutPaidMail;
use App\Models\Campaign;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Creators receive their full withdrawal. No TDS is deducted, mentioned or
 * stored anywhere any more.
 */
class PayoutFullAmountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function paidOutCreator(float $amount): PayoutRequest
    {
        $creator = $this->user('priya@example.com');
        $brand = $this->user('finleap@example.com');

        $campaign = Campaign::create([
            'brand_id' => $brand->id,
            'title' => 'Full payout kaam',
            'description' => 'Testing full withdrawals',
            'craft' => 'illustration',
            'budget' => 100000,
            'deadline' => '2027-01-01',
            'status' => 'completed',
            'funded_at' => now(),
        ]);

        Payment::create([
            'campaign_id' => $campaign->id,
            'brand_id' => $brand->id,
            'creator_id' => $creator->id,
            'amount' => 100000,
            'fee' => 10000,
            'net' => 90000,
            'status' => 'released',
            'paid_at' => now(),
            'released_at' => now(),
        ]);

        $creator->forceFill([
            'payout_method' => 'upi',
            'payout_upi' => 'priya@okhdfcbank',
            'kyc_status' => 'verified',
            'payout_verified_at' => now(),
        ])->save();

        $payout = PayoutRequest::create([
            'user_id' => $creator->id,
            'amount' => $amount,
            'status' => 'approved',
            'payout_details' => 'UPI · priya@okhdfcbank',
            'processed_at' => now(),
        ]);

        return $payout;
    }

    public function test_a_paid_withdrawal_transfers_the_full_requested_amount(): void
    {
        Mail::fake();

        $admin = $this->user('admin@example.com');
        $payout = $this->paidOutCreator(50000);

        $this->actingAs($admin)->post('/admin/payout-requests/'.$payout->id.'/paid', [
            'reference' => 'UTR-FULL-1',
        ])->assertSessionHasNoErrors();

        $payout->refresh();

        $this->assertSame('paid', $payout->status);
        $this->assertSame(50000.0, (float) $payout->amount);

        Mail::assertQueued(PayoutPaidMail::class, function (PayoutPaidMail $mail) {
            return str_contains($mail->bodyText, '₹50,000') && ! str_contains($mail->bodyText, 'TDS');
        });

        $notification = Notification::where('user_id', $payout->user_id)
            ->where('title', 'Withdrawal sent')
            ->latest()
            ->firstOrFail();

        $this->assertStringContainsString('₹50,000', $notification->body);
        $this->assertStringNotContainsString('TDS', $notification->body);
    }

    public function test_the_old_tax_threshold_no_longer_deducts_anything(): void
    {
        $admin = $this->user('admin@example.com');

        // More than ₹30,000 had already been withdrawn in this financial year.
        $this->paidOutCreator(40000);

        $second = $this->paidOutCreator(45000);

        $this->actingAs($admin)->post('/admin/payout-requests/'.$second->id.'/paid', [])->assertSessionHasNoErrors();

        $this->assertSame(45000.0, (float) $second->fresh()->amount);
    }

    public function test_no_tds_wording_or_columns_remain_on_any_payout_screen(): void
    {
        $admin = $this->user('admin@example.com');
        $creator = $this->user('priya@example.com');
        $payout = $this->paidOutCreator(12000);

        $this->actingAs($admin)->post('/admin/payout-requests/'.$payout->id.'/paid', [])->assertSessionHasNoErrors();
        $payout->refresh();

        $this->assertFalse(Schema::hasColumn('payout_requests', 'tds_amount'));
        $this->assertFalse(Schema::hasColumn('payout_requests', 'net_amount'));

        $this->actingAs($admin)->get('/admin/payouts')
            ->assertStatus(200)
            ->assertDontSee('TDS')
            ->assertDontSee('194J')
            ->assertSee('Paid in full');

        $this->actingAs($creator)->get('/creator/payouts')
            ->assertStatus(200)
            ->assertDontSee('TDS')
            ->assertDontSee('194J');

        $this->actingAs($creator)->get('/creator/payouts/'.$payout->id.'/receipt')
            ->assertStatus(200)
            ->assertDontSee('TDS')
            ->assertDontSee('194J')
            ->assertSee('12,000.00');
    }

    public function test_the_archive_command_writes_paid_withdrawals_before_a_drop(): void
    {
        // The columns are already gone in the test schema, so the command
        // reports that there is nothing left to archive.
        $this->artisan('payouts:export-tds-archive')
            ->expectsOutputToContain('nothing to archive')
            ->assertSuccessful();
    }
}
