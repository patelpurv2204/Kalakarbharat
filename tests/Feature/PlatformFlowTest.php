<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Milestone;
use App\Models\Payment;
use App\Models\PaymentTopup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlatformFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // Fake gateway credentials so funding tests do not depend on .env.
        config(['razorpay.key_id' => 'rzp_test', 'razorpay.key_secret' => 'testsecret']);
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function campaign(User $brand, array $overrides = []): Campaign
    {
        return Campaign::create(array_merge([
            'brand_id' => $brand->id,
            'title' => 'Test brief ' . uniqid(),
            'description' => 'Testing',
            'craft' => 'illustration',
            'budget' => 10000,
            'deadline' => '2027-01-01',
            'status' => 'open',
            // Kaam is only visible once funded; tests opt out with funded_at => null.
            'funded_at' => now(),
        ], $overrides));
    }

    public function test_admin_area_is_admin_only(): void
    {
        $creator = $this->user('priya@example.com');
        $admin = $this->user('admin@example.com');

        $this->actingAs($creator)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($creator)->get('/admin/users')->assertStatus(403);
        $this->actingAs($creator)->get('/admin/reports')->assertStatus(403);

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/users')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/reports')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/payouts')->assertStatus(200);

        $this->actingAs($creator)->get('/admin/payouts')->assertStatus(403);
    }

    public function test_non_admin_cannot_toggle_users(): void
    {
        $target = $this->user('finleap@example.com');

        $this->actingAs($this->user('priya@example.com'))
            ->post('/admin/users/' . $target->id . '/toggle')
            ->assertStatus(403);

        $this->assertTrue((bool) $target->fresh()->is_active);
    }

    public function test_admin_cannot_suspend_self(): void
    {
        $admin = $this->user('admin@example.com');

        $this->actingAs($admin)
            ->post('/admin/users/' . $admin->id . '/toggle')
            ->assertSessionHasErrors('user');

        $this->assertTrue((bool) $admin->fresh()->is_active);
    }

    public function test_suspended_user_cannot_log_in(): void
    {
        $user = $this->user('priya@example.com');
        $user->update(['is_active' => false]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_brand_cannot_apply_to_campaigns(): void
    {
        $brand = $this->user('finleap@example.com');
        $campaign = $this->campaign($brand);

        $this->actingAs($brand)
            ->post('/campaigns/' . $campaign->id . '/apply', ['cover_letter' => 'I am a brand'])
            ->assertStatus(403);

        $this->assertDatabaseMissing('applications', ['campaign_id' => $campaign->id]);
    }

    public function test_apply_rejects_closed_campaign_and_invalid_budget(): void
    {
        $creator = $this->user('priya@example.com');
        $brand = $this->user('finleap@example.com');
        $closed = $this->campaign($brand, ['status' => 'completed']);

        $this->actingAs($creator)
            ->post('/campaigns/' . $closed->id . '/apply', ['cover_letter' => 'late'])
            ->assertSessionHasErrors('apply');

        $open = $this->campaign($brand);

        $this->actingAs($creator)
            ->post('/campaigns/' . $open->id . '/apply', ['proposed_budget' => 'lots'])
            ->assertSessionHasErrors('proposed_budget');

        $this->assertDatabaseMissing('applications', ['campaign_id' => $open->id]);
    }

    public function test_apply_locks_campaign_and_accept_syncs_claim(): void
    {
        $creator = $this->user('priya@example.com');
        $brand = $this->user('codecraft@example.com');
        $campaign = $this->campaign($brand);

        $this->actingAs($creator)
            ->post('/campaigns/' . $campaign->id . '/apply', [
                'cover_letter' => 'Hire me', 'proposed_budget' => 9000,
            ])->assertSessionHasNoErrors();

        $this->assertSame($creator->id, $campaign->fresh()->claimed_by);
        $this->assertSame(1, (int) $campaign->fresh()->applicants_count);

        $application = Application::where('campaign_id', $campaign->id)->firstOrFail();

        $this->actingAs($brand)
            ->post('/brand/applications/' . $application->id, ['status' => 'accepted'])
            ->assertSessionHasNoErrors();

        $this->assertSame('accepted', $application->fresh()->status);
        $this->assertSame('in-progress', $campaign->fresh()->status);
        $this->assertSame($creator->id, $campaign->fresh()->claimed_by);
        $this->assertDatabaseHas('notifications', ['user_id' => $creator->id, 'type' => 'application']);
    }

    public function test_accepting_a_higher_proposed_rate_collects_the_remaining_funds(): void
    {
        Http::fake(['api.razorpay.com/*' => Http::response([
            'id' => 'order_topup', 'amount' => 500000, 'currency' => 'INR',
        ], 200)]);

        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $campaign = $this->campaign($brand);

        $payment = Payment::create([
            'campaign_id' => $campaign->id,
            'brand_id' => $brand->id,
            'creator_id' => $creator->id,
            'amount' => 10000, 'fee' => 2000, 'net' => 8000,
            'status' => 'escrow', 'paid_at' => now(),
        ]);

        $this->actingAs($creator)
            ->post('/campaigns/' . $campaign->id . '/apply', ['proposed_budget' => 15000])
            ->assertSessionHasNoErrors();

        $application = Application::where('campaign_id', $campaign->id)->firstOrFail();

        $this->actingAs($brand)
            ->post('/brand/applications/' . $application->id, ['status' => 'accepted'])
            ->assertSessionHasNoErrors();

        $this->assertSame(5000.0, $campaign->fresh()->topUpDue());

        // The brand cannot sign off before the agreed rate is fully funded.
        $this->actingAs($brand)
            ->post('/brand/campaigns/' . $campaign->id . '/approve-work')
            ->assertSessionHasErrors('pay');
        $this->assertNull($payment->fresh()->release_requested_at);

        // Only the campaign owner can pay the balance.
        $this->actingAs($creator)
            ->get('/campaigns/' . $campaign->id . '/topup')
            ->assertStatus(403);

        $this->actingAs($brand)
            ->get('/campaigns/' . $campaign->id . '/topup')
            ->assertStatus(200);

        $topUp = PaymentTopup::where('campaign_id', $campaign->id)->firstOrFail();
        $this->assertSame('5000.00', $topUp->amount);
        $this->assertSame('1000.00', $topUp->fee);
        $this->assertSame('pending', $topUp->status);

        config(['razorpay.key_secret' => 'testsecret']);
        $signature = hash_hmac('sha256', 'order_topup|pay_topup', 'testsecret');

        $this->actingAs($brand)->post('/payments/verify', [
            'razorpay_order_id' => 'order_topup',
            'razorpay_payment_id' => 'pay_topup',
            'razorpay_signature' => $signature,
            'campaign_id' => $campaign->id,
        ])->assertRedirect('/payments');

        $this->assertSame('paid', $topUp->fresh()->status);

        // The balance is folded into the single escrow payment.
        $payment->refresh();
        $this->assertSame('15000.00', $payment->amount);
        $this->assertSame('3000.00', $payment->fee);
        $this->assertSame('12000.00', $payment->net);
        $this->assertSame(0.0, $campaign->fresh()->topUpDue());

        // Verifying again must not double-count the top-up.
        $this->actingAs($brand)->post('/payments/verify', [
            'razorpay_order_id' => 'order_topup',
            'razorpay_payment_id' => 'pay_topup',
            'razorpay_signature' => $signature,
            'campaign_id' => $campaign->id,
        ])->assertRedirect('/payments');
        $this->assertSame('15000.00', $payment->fresh()->amount);

        $this->actingAs($brand)
            ->post('/brand/campaigns/' . $campaign->id . '/approve-work')
            ->assertSessionHasNoErrors();
        $this->assertNotNull($payment->fresh()->release_requested_at);
    }

    public function test_brand_pays_before_a_creator_and_the_kaam_goes_live_on_payment(): void
    {
        Http::fake(['api.razorpay.com/*' => Http::response([
            'id' => 'order_pre', 'amount' => 1000000, 'currency' => 'INR',
        ], 200)]);

        $brand = $this->user('finleap@example.com');
        $campaign = $this->campaign($brand, ['funded_at' => null]);

        $this->actingAs($brand)->get('/campaigns/' . $campaign->id . '/pay')->assertStatus(200);

        $payment = Payment::where('campaign_id', $campaign->id)->firstOrFail();
        $this->assertNull($payment->creator_id);
        $this->assertSame('pending', $payment->status);
        $this->assertNull($campaign->fresh()->funded_at);

        config(['razorpay.key_secret' => 'testsecret']);
        $signature = hash_hmac('sha256', 'order_pre|pay_pre', 'testsecret');

        $this->actingAs($brand)->post('/payments/verify', [
            'razorpay_order_id' => 'order_pre',
            'razorpay_payment_id' => 'pay_pre',
            'razorpay_signature' => $signature,
            'campaign_id' => $campaign->id,
        ])->assertRedirect('/payments');

        $this->assertSame('escrow', $payment->fresh()->status);
        $this->assertNotNull($campaign->fresh()->funded_at);
    }

    public function test_funding_without_gateway_keys_explains_the_problem(): void
    {
        config(['razorpay.key_id' => '', 'razorpay.key_secret' => '']);

        $brand = $this->user('finleap@example.com');
        $campaign = $this->campaign($brand, ['funded_at' => null]);

        $this->actingAs($brand)
            ->get('/campaigns/' . $campaign->id . '/pay')
            ->assertSessionHasErrors('pay');

        $this->assertDatabaseMissing('payments', ['campaign_id' => $campaign->id]);

        $this->actingAs($brand)
            ->get('/payments')
            ->assertSee('Razorpay is not configured yet');
    }

    public function test_unfunded_kaam_is_invisible_and_not_applicable(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $campaign = $this->campaign($brand, ['funded_at' => null]);

        $visible = $this->actingAs($creator)->get('/campaigns')->viewData('campaigns')->pluck('id');
        $this->assertFalse($visible->contains($campaign->id));

        $this->actingAs($creator)->get('/campaigns/' . $campaign->id)->assertStatus(404);
        $this->actingAs($creator)
            ->post('/campaigns/' . $campaign->id . '/apply', ['cover_letter' => 'pick me'])
            ->assertSessionHasErrors('apply');

        $this->assertDatabaseMissing('applications', ['campaign_id' => $campaign->id]);

        // The brand that posted it can still open it to pay.
        $this->actingAs($brand)->get('/campaigns/' . $campaign->id)->assertStatus(200);
    }

    public function test_only_the_platform_releases_money_after_the_brand_approves(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $admin = $this->user('admin@example.com');
        $campaign = $this->campaign($brand);

        Application::create([
            'campaign_id' => $campaign->id, 'creator_id' => $creator->id, 'status' => 'accepted',
        ]);
        $campaign->forceFill(['claimed_by' => $creator->id, 'status' => 'in-progress'])->save();

        $payment = Payment::create([
            'campaign_id' => $campaign->id,
            'brand_id' => $brand->id,
            'creator_id' => $creator->id,
            'amount' => 10000, 'fee' => 2000, 'net' => 8000,
            'status' => 'escrow', 'paid_at' => now(),
        ]);

        // Brands cannot pay the creator themselves any more.
        $this->actingAs($brand)
            ->post('/admin/payments/' . $payment->id . '/release')
            ->assertStatus(403);

        // The platform waits for the brand's approval.
        $this->actingAs($admin)
            ->post('/admin/payments/' . $payment->id . '/release')
            ->assertSessionHasErrors('pay');
        $this->assertSame('escrow', $payment->fresh()->status);

        $this->actingAs($brand)
            ->post('/brand/campaigns/' . $campaign->id . '/approve-work')
            ->assertSessionHasNoErrors();

        $this->assertNotNull($payment->fresh()->release_requested_at);
        $this->assertNotNull($campaign->fresh()->work_approved_at);

        $kaamBefore = (int) $creator->fresh()->kaam_count;

        $this->actingAs($admin)
            ->post('/admin/payments/' . $payment->id . '/release')
            ->assertSessionHasNoErrors();

        $payment->refresh();
        $this->assertSame('released', $payment->status);
        $this->assertSame($admin->id, $payment->released_by);
        $this->assertSame('completed', $campaign->fresh()->status);
        $this->assertSame($kaamBefore + 1, (int) $creator->fresh()->kaam_count);
    }

    public function test_funding_and_signature_verification(): void
    {
        Http::fake(['api.razorpay.com/*' => Http::response([
            'id' => 'order_test', 'amount' => 1000000, 'currency' => 'INR',
        ], 200)]);

        $brand = $this->user('finleap@example.com');
        $creator = $this->user('ritu@example.com');
        $campaign = $this->campaign($brand, ['funded_at' => null]);
        Application::create([
            'campaign_id' => $campaign->id, 'creator_id' => $creator->id, 'status' => 'accepted',
        ]);

        $this->actingAs($brand)->get('/campaigns/' . $campaign->id . '/pay')->assertStatus(200);

        $payment = Payment::where('campaign_id', $campaign->id)->firstOrFail();
        $this->assertSame($creator->id, $payment->creator_id);
        $this->assertSame('pending', $payment->status);

        config(['razorpay.key_secret' => 'testsecret']);
        $signature = hash_hmac('sha256', 'order_test|pay_test', 'testsecret');

        $this->actingAs($brand)->post('/payments/verify', [
            'razorpay_order_id' => 'order_test',
            'razorpay_payment_id' => 'pay_test',
            'razorpay_signature' => $signature,
            'campaign_id' => $campaign->id,
        ])->assertRedirect('/payments');

        $this->assertSame('escrow', $payment->fresh()->status);
    }

    public function test_mismatched_campaign_cannot_be_verified(): void
    {
        $payment = Payment::where('status', 'pending')->firstOrFail();
        $payment->update(['razorpay_order_id' => 'order_mismatch']);
        config(['razorpay.key_secret' => 'testsecret']);
        $signature = hash_hmac('sha256', 'order_mismatch|pay_mismatch', 'testsecret');

        $other = $this->campaign($this->user('finleap@example.com'));

        $this->actingAs(User::find($payment->brand_id))->post('/payments/verify', [
            'razorpay_order_id' => 'order_mismatch',
            'razorpay_payment_id' => 'pay_mismatch',
            'razorpay_signature' => $signature,
            'campaign_id' => $other->id,
        ])->assertSessionHasErrors('pay');

        $this->assertSame('pending', $payment->fresh()->status);
    }

    public function test_milestone_lifecycle_still_works(): void
    {
        $brand = $this->user('codecraft@example.com');
        $creator = $this->user('priya@example.com');
        $campaign = $this->campaign($brand);
        Application::create([
            'campaign_id' => $campaign->id, 'creator_id' => $creator->id, 'status' => 'accepted',
        ]);

        $this->actingAs($brand)->post('/brand/milestones', [
            'campaign_id' => $campaign->id, 'title' => 'Draft',
        ])->assertSessionHasNoErrors();

        $milestone = Milestone::where('campaign_id', $campaign->id)->where('title', 'Draft')->firstOrFail();
        $this->assertSame($creator->id, $milestone->creator_id);

        $this->actingAs($creator)->post('/creator/milestones/' . $milestone->id, ['status' => 'in-progress'])
            ->assertSessionHasNoErrors();
        $this->actingAs($creator)->post('/creator/milestones/' . $milestone->id, [
            'status' => 'submitted', 'delivery_url' => 'https://example.com/work',
        ])->assertSessionHasNoErrors();
        $this->actingAs($brand)->post('/brand/milestones/' . $milestone->id . '/review', ['status' => 'approved'])
            ->assertSessionHasNoErrors();

        $this->assertSame('approved', $milestone->fresh()->status);
    }

    public function test_campaign_post_trims_tags_and_deliverables(): void
    {
        $brand = $this->user('codecraft@example.com');

        $this->actingAs($brand)->post('/brand/post', [
            'title' => 'Poster series', 'description' => 'Ten posters', 'craft' => 'illustration',
            'budget' => 15000, 'deadline' => '2027-02-01',
            'tags' => 'poster, print', 'deliverables' => "10 posters\nprint files",
        ])->assertSessionHasNoErrors();

        $campaign = $brand->createdCampaigns()->where('title', 'Poster series')->firstOrFail();
        $this->assertSame(['poster', 'print'], $campaign->tags);
        $this->assertSame(['10 posters', 'print files'], $campaign->deliverables);
    }

    public function test_pincode_priority_still_applies(): void
    {
        $priya = $this->user('priya@example.com');   // 560001
        $finleap = $this->user('finleap@example.com'); // 560001
        $codecraft = $this->user('codecraft@example.com'); // 411001

        $brandIds = $this->actingAs($priya)->get('/campaigns')
            ->viewData('campaigns')->pluck('brand_id')->all();

        $this->assertSame($finleap->id, $brandIds[0]);
        $this->assertSame($codecraft->id, $brandIds[array_key_last($brandIds)]);

        $pincodes = $this->actingAs($finleap)->get('/brand/discover')
            ->viewData('creators')->pluck('pincode')->all();

        $this->assertSame('560001', $pincodes[0]);
    }

    public function test_gateway_errors_are_reported_and_leave_no_payment_behind(): void
    {
        Http::fake(['api.razorpay.com/*' => Http::response([
            'error' => ['code' => 'BAD_REQUEST_ERROR', 'description' => 'Authentication failed'],
        ], 401)]);

        $brand = $this->user('finleap@example.com');
        $campaign = $this->campaign($brand, ['funded_at' => null]);

        $this->actingAs($brand)
            ->get('/campaigns/' . $campaign->id . '/pay')
            ->assertSessionHasErrors('pay');

        $this->assertDatabaseMissing('payments', ['campaign_id' => $campaign->id]);
        $this->assertNull($campaign->fresh()->funded_at);
    }

    public function test_unknown_order_is_reported_instead_of_404(): void
    {
        config(['razorpay.key_secret' => 'testsecret']);
        $brand = $this->user('finleap@example.com');
        $campaign = $this->campaign($brand, ['funded_at' => null]);

        $signature = hash_hmac('sha256', 'order_missing|pay_missing', 'testsecret');

        $this->actingAs($brand)->post('/payments/verify', [
            'razorpay_order_id' => 'order_missing',
            'razorpay_payment_id' => 'pay_missing',
            'razorpay_signature' => $signature,
            'campaign_id' => $campaign->id,
        ])->assertRedirect('/payments')->assertSessionHasErrors('pay');

        $this->assertNull($campaign->fresh()->funded_at);
    }

    public function test_verifying_twice_does_not_double_fund(): void
    {
        Http::fake(['api.razorpay.com/*' => Http::response([
            'id' => 'order_twice', 'amount' => 1000000, 'currency' => 'INR',
        ], 200)]);

        $brand = $this->user('finleap@example.com');
        $campaign = $this->campaign($brand, ['funded_at' => null]);

        $this->actingAs($brand)->get('/campaigns/' . $campaign->id . '/pay')->assertStatus(200);

        config(['razorpay.key_secret' => 'testsecret']);
        $signature = hash_hmac('sha256', 'order_twice|pay_twice', 'testsecret');
        $payload = [
            'razorpay_order_id' => 'order_twice',
            'razorpay_payment_id' => 'pay_twice',
            'razorpay_signature' => $signature,
            'campaign_id' => $campaign->id,
        ];

        $this->actingAs($brand)->post('/payments/verify', $payload)->assertRedirect('/payments');
        $fundedAt = $campaign->fresh()->funded_at;

        $this->actingAs($brand)->post('/payments/verify', $payload)->assertRedirect('/payments');

        $this->assertSame(1, Payment::where('campaign_id', $campaign->id)->where('status', 'escrow')->count());
        $this->assertEquals($fundedAt, $campaign->fresh()->funded_at);
    }

    public function test_webhook_funds_the_kaam_when_the_browser_never_returns(): void
    {
        config(['razorpay.webhook_secret' => 'whsec_test']);

        $brand = $this->user('finleap@example.com');
        $campaign = $this->campaign($brand, ['funded_at' => null]);

        $payment = Payment::create([
            'campaign_id' => $campaign->id,
            'brand_id' => $brand->id,
            'amount' => 10000, 'fee' => 2000, 'net' => 8000,
            'status' => 'pending', 'razorpay_order_id' => 'order_hook',
        ]);

        $body = json_encode([
            'event' => 'payment.captured',
            'payload' => ['payment' => ['entity' => [
                'id' => 'pay_hook', 'order_id' => 'order_hook', 'status' => 'captured',
            ]]],
        ]);

        $signature = hash_hmac('sha256', $body, 'whsec_test');

        $this->call('POST', '/razorpay/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => $signature,
        ], $body)->assertStatus(200);

        $payment->refresh();
        $this->assertSame('escrow', $payment->status);
        $this->assertSame('pay_hook', $payment->razorpay_payment_id);
        $this->assertNotNull($campaign->fresh()->funded_at);
    }

    public function test_creators_and_brands_can_publish_social_links(): void
    {
        $creator = $this->user('priya@example.com');
        $brand = $this->user('finleap@example.com');

        $this->actingAs($creator)->post('/creator/profile', [
            'name' => $creator->name,
            'instagram' => 'instagram.com/priya.draws',
            'behance' => 'https://behance.net/priya',
            'twitter' => '@priya',
            'social_links' => ['dribbble' => 'dribbble.com/priya'],
        ])->assertSessionHasNoErrors();

        $creator->refresh();
        $this->assertSame('https://instagram.com/priya.draws', $creator->instagram);
        $this->assertSame('https://behance.net/priya', $creator->behance);
        $this->assertNull($creator->twitter); // a bare @handle is not a link
        $this->assertSame('https://dribbble.com/priya', $creator->dribbble);
        $this->assertSame('https://dribbble.com/priya', $creator->socialAccounts()['dribbble']);

        $this->actingAs($brand)->post('/brand/profile', [
            'name' => $brand->name,
            'company_name' => 'FinLeap',
            'linkedin' => 'linkedin.com/company/finleap',
        ])->assertSessionHasNoErrors();

        $this->assertSame('https://linkedin.com/company/finleap', $brand->fresh()->linkedin);

        // Brands browsing creators see the links.
        $this->actingAs($brand)->get('/brand/discover')
            ->assertSee('https://instagram.com/priya.draws');
    }

    public function test_webhook_rejects_a_bad_signature(): void
    {
        config(['razorpay.webhook_secret' => 'whsec_test']);

        $body = json_encode([
            'event' => 'payment.captured',
            'payload' => ['payment' => ['entity' => ['id' => 'pay_x', 'order_id' => 'order_x']]],
        ]);

        $this->call('POST', '/razorpay/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => 'nope',
        ], $body)->assertStatus(400);
    }
}
