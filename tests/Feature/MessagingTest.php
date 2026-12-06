<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessagingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function campaign(User $brand): Campaign
    {
        return Campaign::create([
            'brand_id' => $brand->id,
            'title' => 'Chat brief ' . uniqid(),
            'description' => 'Testing chat',
            'craft' => 'illustration',
            'budget' => 10000,
            'deadline' => '2027-01-01',
            'status' => 'open',
            'funded_at' => now(),
        ]);
    }

    private function thread(User $brand, User $creator): Conversation
    {
        $campaign = $this->campaign($brand);

        Application::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'status' => 'accepted',
        ]);

        return Conversation::between($brand->id, $creator->id, $campaign->id);
    }

    public function test_accepting_an_application_opens_one_thread_between_brand_and_creator(): void
    {
        $brand = $this->user('codecraft@example.com');
        $creator = $this->user('priya@example.com');
        $campaign = $this->campaign($brand);

        $this->actingAs($creator)->post('/campaigns/' . $campaign->id . '/apply', [
            'cover_letter' => 'Hire me',
        ])->assertSessionHasNoErrors();

        $application = Application::where('campaign_id', $campaign->id)->firstOrFail();

        $this->actingAs($brand)->post('/brand/applications/' . $application->id, [
            'status' => 'accepted',
        ])->assertSessionHasNoErrors();

        $conversations = Conversation::where('campaign_id', $campaign->id)->get();
        $this->assertCount(1, $conversations);
        $this->assertTrue($conversations->first()->hasParticipant($brand));
        $this->assertTrue($conversations->first()->hasParticipant($creator));

        // A second acceptance on the same kaam must not open a duplicate.
        Conversation::between($brand->id, $creator->id, $campaign->id);
        $this->assertSame(1, Conversation::where('campaign_id', $campaign->id)->count());
    }

    public function test_a_message_notifies_the_recipient_once_and_opening_the_thread_marks_it_read(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $conversation = $this->thread($brand, $creator);

        $this->actingAs($creator)
            ->post('/messages/' . $conversation->id . '/send', ['body' => 'Hello, when can we start?'])
            ->assertSessionHasNoErrors();

        $message = Message::where('conversation_id', $conversation->id)->firstOrFail();
        $this->assertFalse($message->is_read);
        $this->assertSame(1, Notification::where('user_id', $brand->id)->where('type', 'message')->count());

        // A burst of messages is throttled to a single notification and email.
        $this->actingAs($creator)
            ->post('/messages/' . $conversation->id . '/send', ['body' => 'Second message'])
            ->assertSessionHasNoErrors();
        $this->assertSame(1, Notification::where('user_id', $brand->id)->where('type', 'message')->count());

        $this->actingAs($brand)->get('/messages?chat=' . $conversation->id)
            ->assertStatus(200)
            ->assertSee('Hello, when can we start?');

        $this->assertSame(0, $conversation->unreadCountFor($brand));
    }

    public function test_only_participants_can_read_a_thread_and_only_they_can_post(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $outsider = $this->user('ravi@example.com');
        $conversation = $this->thread($brand, $creator);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $creator->id,
            'body' => 'Private brief detail',
        ]);

        $this->actingAs($outsider)->get('/messages?chat=' . $conversation->id)
            ->assertStatus(200)
            ->assertDontSee('Private brief detail');

        $this->actingAs($outsider)
            ->post('/messages/' . $conversation->id . '/send', ['body' => 'Let me in'])
            ->assertStatus(403);

        $this->assertSame(1, Message::where('conversation_id', $conversation->id)->count());
    }

    public function test_an_admin_with_user_details_may_read_but_not_write(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $admin = $this->user('admin@example.com');
        $conversation = $this->thread($brand, $creator);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $creator->id,
            'body' => 'Support needs to see this',
        ]);

        $this->actingAs($admin)->get('/messages?chat=' . $conversation->id)
            ->assertStatus(200)
            ->assertSee('Support needs to see this')
            ->assertSee('Read-only support view');

        $this->actingAs($admin)
            ->post('/messages/' . $conversation->id . '/send', ['body' => 'Admin reply'])
            ->assertStatus(403);

        $this->assertSame(1, Message::where('conversation_id', $conversation->id)->count());
    }

    public function test_message_body_is_required_and_capped(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $conversation = $this->thread($brand, $creator);

        $this->actingAs($creator)
            ->post('/messages/' . $conversation->id . '/send', ['body' => '   '])
            ->assertSessionHasErrors('body');

        $this->actingAs($creator)
            ->post('/messages/' . $conversation->id . '/send', ['body' => str_repeat('a', 2001)])
            ->assertSessionHasErrors('body');

        $this->assertSame(0, Message::where('conversation_id', $conversation->id)->count());
    }

    public function test_a_brand_can_start_a_thread_about_their_own_kaam_only(): void
    {
        $brand = $this->user('finleap@example.com');
        $otherBrand = $this->user('codecraft@example.com');
        $creator = $this->user('priya@example.com');
        $campaign = $this->campaign($brand);
        Application::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'status' => 'pending',
        ]);

        $this->actingAs($brand)
            ->post('/messages/with/' . $creator->id, ['campaign_id' => $campaign->id])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Conversation::where('campaign_id', $campaign->id)->count());

        $this->actingAs($otherBrand)
            ->post('/messages/with/' . $creator->id, ['campaign_id' => $campaign->id])
            ->assertStatus(403);
    }
}
