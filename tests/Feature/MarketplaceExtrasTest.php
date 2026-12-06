<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\PayoutRequest;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class MarketplaceExtrasTest extends TestCase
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

    public function test_a_brand_can_review_a_creator_after_approving_the_work(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');

        $campaign = Campaign::create([
            'brand_id' => $brand->id,
            'title' => 'Reviewable kaam',
            'description' => 'Testing reviews',
            'craft' => 'illustration',
            'budget' => 10000,
            'deadline' => '2027-01-01',
            'status' => 'in-progress',
            'funded_at' => now(),
            'claimed_by' => $creator->id,
            'work_approved_at' => now(),
        ]);

        Application::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'status' => 'accepted',
        ]);

        $this->actingAs($brand)->post('/brand/campaigns/'.$campaign->id.'/review', [
            'rating' => 5,
            'comment' => 'Fantastic work, delivered early.',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('reviews', [
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'rating' => 5,
        ]);
        $this->assertSame(5.0, (float) $creator->fresh()->rating);

        // The same brand cannot review the same kaam twice.
        $this->actingAs($brand)->post('/brand/campaigns/'.$campaign->id.'/review', [
            'rating' => 1,
        ])->assertSessionHas('info');

        $this->assertSame(1, Review::where('campaign_id', $campaign->id)->count());
    }

    public function test_a_creator_can_request_a_withdrawal_and_the_platform_can_pay_it(): void
    {
        $creator = $this->user('priya@example.com');
        $admin = $this->user('admin@example.com');
        $brand = $this->user('finleap@example.com');

        $campaign = Campaign::create([
            'brand_id' => $brand->id,
            'title' => 'Paid kaam',
            'description' => 'Testing payouts',
            'craft' => 'illustration',
            'budget' => 10000,
            'deadline' => '2027-01-01',
            'status' => 'completed',
            'funded_at' => now(),
        ]);

        Payment::create([
            'campaign_id' => $campaign->id,
            'brand_id' => $brand->id,
            'creator_id' => $creator->id,
            'amount' => 50000,
            'fee' => 10000,
            'net' => 40000,
            'status' => 'released',
            'paid_at' => now(),
            'released_at' => now(),
        ]);

        $creator->forceFill([
            'payout_method' => 'upi',
            'payout_upi' => 'priya@okhdfcbank',
            'pan' => 'ABCDE1234F',
            'kyc_status' => 'verified',
            'payout_verified_at' => now(),
        ])->save();

        $this->actingAs($creator)->post('/creator/payouts', [
            'amount' => 35000,
            'note' => 'First withdrawal',
        ])->assertSessionHasNoErrors();

        $payout = PayoutRequest::where('user_id', $creator->id)->firstOrFail();
        $this->assertSame('pending', $payout->status);

        // A second request cannot run while the first is open.
        $this->actingAs($creator)->post('/creator/payouts', ['amount' => 1000])
            ->assertSessionHasErrors('amount');

        $this->actingAs($admin)->post('/admin/payout-requests/'.$payout->id.'/approve', [])
            ->assertSessionHasNoErrors();

        $this->assertSame('approved', $payout->fresh()->status);

        $this->actingAs($admin)->post('/admin/payout-requests/'.$payout->id.'/paid', [
            'reference' => 'UTR123456',
        ])->assertSessionHasNoErrors();

        $payout->refresh();
        $this->assertSame('paid', $payout->status);
        $this->assertSame('UTR123456', $payout->reference);
        $this->assertSame(3500.0, (float) $payout->tds_amount);
        $this->assertSame(31500.0, (float) $payout->net_amount);
        $this->assertTrue(Notification::where('user_id', $creator->id)->where('type', 'payment')->exists());
    }

    public function test_the_notifications_page_lists_and_marks_everything_read(): void
    {
        $creator = $this->user('priya@example.com');

        Notification::create([
            'user_id' => $creator->id,
            'type' => 'system',
            'title' => 'A fresh unread update',
        ]);

        $this->actingAs($creator)->get('/notifications')
            ->assertStatus(200)
            ->assertSee('All notifications')
            ->assertSee('A fresh unread update');

        $this->assertTrue(Notification::where('user_id', $creator->id)->unread()->exists());

        $this->actingAs($creator)->post('/notifications/read-all')->assertRedirect();

        $this->assertFalse(Notification::where('user_id', $creator->id)->unread()->exists());
    }

    public function test_a_valid_reset_token_changes_the_password(): void
    {
        $creator = $this->user('priya@example.com');
        $token = Password::createToken($creator);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $creator->email,
            'password' => 'brand-new-pass',
            'password_confirmation' => 'brand-new-pass',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('brand-new-pass', $creator->fresh()->password));
    }

    public function test_a_bad_reset_token_is_rejected(): void
    {
        $creator = $this->user('priya@example.com');

        $this->post('/reset-password', [
            'token' => 'not-a-real-token',
            'email' => $creator->email,
            'password' => 'brand-new-pass',
            'password_confirmation' => 'brand-new-pass',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $creator->fresh()->password));
    }
}
