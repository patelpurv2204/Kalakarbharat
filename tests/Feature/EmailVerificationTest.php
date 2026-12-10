<?php

namespace Tests\Feature;

use App\Mail\EmailVerificationMail;
use App\Mail\PasswordResetMail;
use App\Mail\WelcomeMail;
use App\Models\Campaign;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::flush();
        $this->seed(DatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        Setting::flush();
        parent::tearDown();
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_unverified_accounts_cannot_post_apply_or_withdraw(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');

        $brand->forceFill(['email_verified_at' => null])->save();
        $creator->forceFill(['email_verified_at' => null])->save();

        $campaign = Campaign::create([
            'brand_id' => $brand->id,
            'title' => 'Gate check',
            'description' => 'Testing',
            'craft' => 'illustration',
            'budget' => 5000,
            'deadline' => '2027-01-01',
            'status' => 'open',
            'funded_at' => now(),
        ]);

        $this->actingAs($brand)->get('/brand/post')->assertRedirect('/email/verify');
        $this->actingAs($brand)->get('/campaigns/'.$campaign->id.'/pay')->assertRedirect('/email/verify');

        $this->actingAs($creator)
            ->post('/campaigns/'.$campaign->id.'/apply', ['cover_letter' => 'Hi'])
            ->assertRedirect('/email/verify');

        $this->actingAs($creator)->post('/creator/payouts', ['amount' => 1000])->assertRedirect('/email/verify');

        $this->assertDatabaseMissing('applications', ['campaign_id' => $campaign->id]);
    }

    public function test_the_verification_notice_renders_for_signed_in_users(): void
    {
        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($creator)->get('/email/verify')
            ->assertStatus(200)
            ->assertSee('Confirm your email')
            ->assertSee($creator->email);
    }

    public function test_a_signed_verification_link_marks_the_account_verified(): void
    {
        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $creator->id,
            'hash' => sha1($creator->email),
        ]);

        $this->actingAs($creator)->get($url)->assertRedirect('/creator/dashboard');

        $this->assertNotNull($creator->fresh()->email_verified_at);
    }

    public function test_a_tampered_verification_hash_is_rejected(): void
    {
        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $creator->id,
            'hash' => sha1('wrong@example.com'),
        ]);

        $this->actingAs($creator)->get($url)->assertStatus(403);
        $this->assertNull($creator->fresh()->email_verified_at);
    }

    public function test_resending_the_link_sends_the_verification_email_immediately(): void
    {
        Mail::fake();

        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($creator)->post('/email/verification-notification')
            ->assertSessionHas('success');

        // Verification must not wait for a queue worker.
        Mail::assertSent(EmailVerificationMail::class);
        Mail::assertNothingQueued();
    }

    public function test_a_signed_link_verifies_a_guest_and_signs_them_in(): void
    {
        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $creator->id,
            'hash' => sha1($creator->email),
        ]);

        // Opening the link on another device: nobody is signed in.
        $this->get($url)->assertRedirect('/creator/dashboard');

        $this->assertNotNull($creator->fresh()->email_verified_at);
        $this->assertAuthenticatedAs($creator->fresh());
    }

    public function test_an_expired_verification_link_is_rejected(): void
    {
        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $url = URL::temporarySignedRoute('verification.verify', now()->subMinute(), [
            'id' => $creator->id,
            'hash' => sha1($creator->email),
        ]);

        $this->get($url)->assertStatus(403);
        $this->assertNull($creator->fresh()->email_verified_at);
    }

    public function test_turning_the_platform_switch_off_ungates_unverified_accounts(): void
    {
        config()->set('app.email_verification', false);

        $brand = $this->user('finleap@example.com');
        $brand->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($brand)->get('/brand/post')->assertStatus(200);
        $this->actingAs($brand)->get('/brand/dashboard')
            ->assertStatus(200)
            ->assertDontSee('Confirm your email to unlock everything');
    }

    public function test_turning_the_platform_switch_off_skips_the_verification_email(): void
    {
        Mail::fake();
        config()->set('app.email_verification', false);

        $this->post('/register', [
            'name' => 'Switch Off Creator',
            'email' => 'switchoff@example.com',
            'phone' => '9876509876',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'creator',
            'craft' => 'illustration',
            'pincode' => '560001',
        ])->assertRedirect('/creator/dashboard');

        $user = $this->user('switchoff@example.com');
        $this->assertNotNull($user->email_verified_at);

        Mail::assertNotSent(EmailVerificationMail::class);
    }

    public function test_the_dashboard_reminds_unverified_users_to_confirm_their_email(): void
    {
        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($creator)->get('/creator/dashboard')
            ->assertStatus(200)
            ->assertSee('Confirm your email to unlock everything')
            ->assertSee($creator->email);
    }

    public function test_login_without_a_pending_page_goes_to_the_role_dashboard(): void
    {
        $creator = $this->user('ritu@example.com');

        $this->post('/login', ['email' => $creator->email, 'password' => 'password'])
            ->assertRedirect('/creator/dashboard');
    }

    public function test_login_returns_to_the_page_that_was_requested(): void
    {
        $creator = $this->user('ritu@example.com');

        $this->get('/creator/payouts')->assertRedirect('/login');

        $this->post('/login', ['email' => $creator->email, 'password' => 'password'])
            ->assertRedirect('/creator/payouts');
    }

    public function test_registration_queues_a_welcome_and_a_verification_email(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'New Creator',
            'email' => 'newcreator@example.com',
            'phone' => '9876543210',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'creator',
            'craft' => 'illustration',
            'pincode' => '560001',
        ])->assertRedirect('/creator/dashboard');

        $user = User::where('email', 'newcreator@example.com')->firstOrFail();
        $this->assertNull($user->email_verified_at);

        Mail::assertQueued(WelcomeMail::class);
        Mail::assertSent(EmailVerificationMail::class);
    }

    public function test_a_password_reset_link_queues_the_branded_email(): void
    {
        Mail::fake();

        $creator = $this->user('priya@example.com');

        $this->post('/forgot-password', ['email' => $creator->email])
            ->assertSessionHas('status');

        Mail::assertQueued(PasswordResetMail::class);
    }

    public function test_the_settings_page_shows_the_email_verification_controls(): void
    {
        $admin = $this->user('admin@example.com');

        $this->actingAs($admin)->get('/admin/settings')
            ->assertStatus(200)
            ->assertSee('Email Verification')
            ->assertSee('Require email verification')
            ->assertSee('name="email_verification_link_minutes"', false)
            ->assertSee('name="email_verification_resend_per_hour"', false)
            ->assertSee('name="email_verification_enabled"', false);
    }

    public function test_an_admin_can_turn_verification_off_from_the_settings_page(): void
    {
        $admin = $this->user('admin@example.com');
        $brand = $this->user('finleap@example.com');
        $brand->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($admin)->post('/admin/settings', [
            'section' => 'email_verification',
            'email_verification_link_minutes' => 30,
            'email_verification_resend_per_hour' => 3,
            // The checkbox is omitted, which means "off".
        ])->assertSessionHas('success');

        $this->assertSame('0', Setting::get('email_verification_enabled'));
        $this->assertSame('30', Setting::get('email_verification_link_minutes'));
        $this->assertSame('3', Setting::get('email_verification_resend_per_hour'));

        // Unverified accounts are no longer gated while the switch is off.
        $this->actingAs($brand)->get('/brand/post')->assertStatus(200);
    }

    public function test_an_admin_can_turn_verification_back_on_from_the_settings_page(): void
    {
        Setting::set('email_verification_enabled', '0');

        $admin = $this->user('admin@example.com');
        $brand = $this->user('finleap@example.com');
        $brand->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($admin)->post('/admin/settings', [
            'section' => 'email_verification',
            'email_verification_enabled' => '1',
            'email_verification_link_minutes' => 60,
            'email_verification_resend_per_hour' => 6,
        ])->assertSessionHas('success');

        $this->assertSame('1', Setting::get('email_verification_enabled'));
        $this->actingAs($brand)->get('/brand/post')->assertRedirect('/email/verify');
    }

    public function test_the_settings_page_rejects_an_out_of_range_link_lifetime(): void
    {
        $admin = $this->user('admin@example.com');

        $this->actingAs($admin)->post('/admin/settings', [
            'section' => 'email_verification',
            'email_verification_enabled' => '1',
            'email_verification_link_minutes' => 1,
            'email_verification_resend_per_hour' => 6,
        ])->assertSessionHasErrors('email_verification_link_minutes');

        $this->assertNull(Setting::get('email_verification_link_minutes'));
    }

    public function test_the_configured_link_lifetime_is_used_in_the_email(): void
    {
        Mail::fake();
        Setting::set('email_verification_link_minutes', '30');

        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($creator)->post('/email/verification-notification')
            ->assertSessionHas('success');

        $sent = null;
        Mail::assertSent(EmailVerificationMail::class, function (EmailVerificationMail $mail) use (&$sent) {
            $sent = $mail;

            return true;
        });

        parse_str((string) parse_url($sent->actionUrl, PHP_URL_QUERY), $query);

        $this->assertEqualsWithDelta(now()->addMinutes(30)->timestamp, (int) ($query['expires'] ?? 0), 5);
        $this->assertStringContainsString('expires in 30 minutes', $sent->bodyText);
    }

    public function test_the_configured_resend_limit_is_enforced(): void
    {
        Mail::fake();
        Setting::set('email_verification_resend_per_hour', '1');

        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($creator)->post('/email/verification-notification')
            ->assertSessionHas('success');

        $this->actingAs($creator)->post('/email/verification-notification')
            ->assertSessionHasErrors('email');

        Mail::assertSent(EmailVerificationMail::class, 1);
    }

    public function test_registration_skips_the_email_when_verification_is_off_in_settings(): void
    {
        Mail::fake();
        Setting::set('email_verification_enabled', '0');

        $this->post('/register', [
            'name' => 'Settings Off Creator',
            'email' => 'settingsoff@example.com',
            'phone' => '9876509877',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'creator',
            'craft' => 'illustration',
            'pincode' => '560001',
        ])->assertRedirect('/creator/dashboard');

        $this->assertNotNull($this->user('settingsoff@example.com')->email_verified_at);
        Mail::assertNotSent(EmailVerificationMail::class);
    }
}
