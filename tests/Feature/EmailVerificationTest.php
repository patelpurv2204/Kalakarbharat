<?php

namespace Tests\Feature;

use App\Mail\EmailVerificationMail;
use App\Mail\PasswordResetMail;
use App\Mail\WelcomeMail;
use App\Models\Campaign;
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
        $this->seed(DatabaseSeeder::class);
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

    public function test_resending_the_link_queues_the_verification_email(): void
    {
        Mail::fake();

        $creator = $this->user('priya@example.com');
        $creator->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($creator)->post('/email/verification-notification')
            ->assertSessionHas('success');

        Mail::assertQueued(EmailVerificationMail::class);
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
        Mail::assertQueued(EmailVerificationMail::class);
    }

    public function test_a_password_reset_link_queues_the_branded_email(): void
    {
        Mail::fake();

        $creator = $this->user('priya@example.com');

        $this->post('/forgot-password', ['email' => $creator->email])
            ->assertSessionHas('status');

        Mail::assertQueued(PasswordResetMail::class);
    }
}
