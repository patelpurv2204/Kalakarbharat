<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Notification;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchedulerTest extends TestCase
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

    private function campaign(User $brand, array $overrides = []): Campaign
    {
        return Campaign::create(array_merge([
            'brand_id' => $brand->id,
            'title' => 'Scheduled brief '.uniqid(),
            'description' => 'Testing schedule',
            'craft' => 'illustration',
            'budget' => 10000,
            'deadline' => now()->addDays(10)->toDateString(),
            'status' => 'open',
            'funded_at' => now(),
        ], $overrides));
    }

    public function test_the_expire_claims_command_reopens_lapsed_kaam(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');

        $campaign = $this->campaign($brand, [
            'claimed_by' => $creator->id,
            'claimed_at' => now()->subHours(2),
        ]);

        $application = Application::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'status' => 'pending',
        ]);

        $this->artisan('campaigns:expire-claims')->assertSuccessful();

        $this->assertNull($campaign->fresh()->claimed_by);
        $this->assertNotNull($application->fresh()->expired_at);
        $this->assertTrue(Notification::where('user_id', $creator->id)->where('type', 'application')->exists());
    }

    public function test_deadline_reminders_go_to_both_sides_once_per_day(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');

        $campaign = $this->campaign($brand, [
            'deadline' => now()->addDays(2)->toDateString(),
            'status' => 'in-progress',
            'claimed_by' => $creator->id,
        ]);

        Application::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'status' => 'accepted',
        ]);

        $this->artisan('campaigns:deadline-reminders --days=3')->assertSuccessful();

        $this->assertSame(1, Notification::where('user_id', $creator->id)->where('type', 'deadline')->count());
        $this->assertSame(1, Notification::where('user_id', $brand->id)->where('type', 'deadline')->count());

        // Running it again the same day must not spam either side.
        $this->artisan('campaigns:deadline-reminders --days=3')->assertSuccessful();

        $this->assertSame(1, Notification::where('user_id', $creator->id)->where('type', 'deadline')->count());
        $this->assertSame(1, Notification::where('user_id', $brand->id)->where('type', 'deadline')->count());
    }

    public function test_reminders_skip_kaam_whose_deadline_is_far_away_or_closed(): void
    {
        $brand = $this->user('finleap@example.com');

        $far = $this->campaign($brand, ['deadline' => now()->addDays(20)->toDateString()]);
        $done = $this->campaign($brand, ['deadline' => now()->addDays(2)->toDateString(), 'status' => 'completed']);

        $this->artisan('campaigns:deadline-reminders --days=3')->assertSuccessful();

        $this->assertSame(0, Notification::where('type', 'deadline')->count());
        $this->assertSame('open', $far->fresh()->status);
        $this->assertSame('completed', $done->fresh()->status);
    }

    public function test_stale_unfunded_kaam_is_closed_and_the_brand_is_told(): void
    {
        $brand = $this->user('finleap@example.com');

        $stale = $this->campaign($brand, ['funded_at' => null]);
        $stale->forceFill(['created_at' => now()->subDays(45)])->save();

        $fresh = $this->campaign($brand, ['funded_at' => null]);

        $this->artisan('campaigns:cleanup --days=30')->assertSuccessful();

        $this->assertSame('cancelled', $stale->fresh()->status);
        $this->assertSame('open', $fresh->fresh()->status);
        $this->assertTrue(Notification::where('user_id', $brand->id)->where('type', 'campaign')->exists());
    }
}
