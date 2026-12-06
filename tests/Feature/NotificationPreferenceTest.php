<?php

namespace Tests\Feature;

use App\Mail\ApplicationReceivedMail;
use App\Mail\NotificationDigestMail;
use App\Models\Campaign;
use App\Models\Conversation;
use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotificationPreferenceTest extends TestCase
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

    public function test_the_preferences_page_renders_with_sensible_defaults(): void
    {
        $creator = $this->user('priya@example.com');

        $this->actingAs($creator)->get('/settings/notifications')
            ->assertStatus(200)
            ->assertSee('Applications &amp; proposals', false)
            ->assertSee('Daily email digest');
    }

    public function test_saving_preferences_persists_every_event(): void
    {
        $creator = $this->user('priya@example.com');

        $this->actingAs($creator)->post('/settings/notifications', [
            'preferences' => [
                'message' => ['email' => '1'],
                'payment' => ['in_app' => '1', 'email' => '1'],
            ],
            'digest_opt_in' => '1',
        ])->assertSessionHas('success');

        $this->assertFalse(NotificationPreference::where('user_id', $creator->id)->where('event', 'message')->first()->in_app);
        $this->assertTrue(NotificationPreference::where('user_id', $creator->id)->where('event', 'message')->first()->email);
        $this->assertFalse(NotificationPreference::where('user_id', $creator->id)->where('event', 'application')->first()->in_app);
        $this->assertTrue((bool) $creator->fresh()->digest_opt_in);
    }

    public function test_muting_in_app_and_email_stops_a_message_notification_and_email(): void
    {
        Mail::fake();

        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');

        NotificationPreference::create([
            'user_id' => $brand->id,
            'event' => 'message',
            'in_app' => false,
            'email' => false,
        ]);

        $conversation = Conversation::between($brand->id, $creator->id);

        $before = Notification::where('user_id', $brand->id)->count();

        $this->actingAs($creator)
            ->post('/messages/'.$conversation->id.'/send', ['body' => 'Muted hello'])
            ->assertSessionHasNoErrors();

        $this->assertSame($before, Notification::where('user_id', $brand->id)->count());
        Mail::assertNothingQueued();
    }

    public function test_email_only_preference_keeps_the_in_app_row_silent_but_mails(): void
    {
        Mail::fake();

        $brand = $this->user('finleap@example.com');

        NotificationPreference::create([
            'user_id' => $brand->id,
            'event' => 'application',
            'in_app' => false,
            'email' => true,
        ]);

        $creator = $this->user('priya@example.com');
        $campaign = Campaign::create([
            'brand_id' => $brand->id,
            'title' => 'Preferences brief',
            'description' => 'Testing',
            'craft' => 'illustration',
            'budget' => 10000,
            'deadline' => '2027-01-01',
            'status' => 'open',
            'funded_at' => now(),
        ]);

        $before = Notification::where('user_id', $brand->id)->count();

        $this->actingAs($creator)
            ->post('/campaigns/'.$campaign->id.'/apply', ['cover_letter' => 'Hire me'])
            ->assertSessionHasNoErrors();

        $this->assertSame($before, Notification::where('user_id', $brand->id)->count());
        Mail::assertQueued(ApplicationReceivedMail::class);
    }

    public function test_the_digest_goes_only_to_opted_in_people_with_unread_items(): void
    {
        Mail::fake();

        $optedIn = $this->user('priya@example.com');
        $notOptedIn = $this->user('ravi@example.com');

        $optedIn->update(['digest_opt_in' => true]);

        Notification::create([
            'user_id' => $optedIn->id,
            'type' => 'system',
            'title' => 'Unread update',
        ]);

        Notification::create([
            'user_id' => $notOptedIn->id,
            'type' => 'system',
            'title' => 'Ignored update',
        ]);

        $this->artisan('notifications:digest')->assertSuccessful();

        Mail::assertQueued(NotificationDigestMail::class, 1);
    }

    public function test_an_empty_digest_is_not_sent(): void
    {
        Mail::fake();

        $creator = $this->user('priya@example.com');
        $creator->update(['digest_opt_in' => true]);
        Notification::where('user_id', $creator->id)->update(['is_read' => true]);

        $this->artisan('notifications:digest')->assertSuccessful();

        Mail::assertNothingQueued();
    }
}
