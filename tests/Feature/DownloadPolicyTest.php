<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Campaign;
use App\Models\Delivery;
use App\Models\Milestone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DownloadPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    private function hiredCampaign(User $brand, User $creator): Campaign
    {
        $campaign = Campaign::create([
            'brand_id' => $brand->id,
            'title' => 'Private files ' . uniqid(),
            'description' => 'Testing downloads',
            'craft' => 'illustration',
            'budget' => 10000,
            'deadline' => '2027-01-01',
            'status' => 'in-progress',
            'funded_at' => now(),
            'claimed_by' => $creator->id,
        ]);

        Application::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'status' => 'accepted',
        ]);

        return $campaign;
    }

    public function test_uploads_land_on_the_private_disk_and_download_for_the_right_people(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $outsider = $this->user('ravi@example.com');
        $admin = $this->user('admin@example.com');
        $campaign = $this->hiredCampaign($brand, $creator);

        $this->actingAs($creator)->post('/creator/projects/' . $campaign->id . '/upload', [
            'work_file' => UploadedFile::fake()->create('deliverable.pdf', 120, 'application/pdf'),
            'note' => 'First cut',
        ])->assertSessionHasNoErrors();

        $delivery = Delivery::where('campaign_id', $campaign->id)->firstOrFail();
        Storage::disk('local')->assertExists($delivery->file_path);
        Storage::disk('public')->assertMissing($delivery->file_path);

        $this->actingAs($creator)->get('/downloads/deliveries/' . $delivery->id)->assertOk();
        $this->actingAs($brand)->get('/downloads/deliveries/' . $delivery->id)->assertOk();
        $this->actingAs($admin)->get('/downloads/deliveries/' . $delivery->id)->assertOk();
        $this->actingAs($outsider)->get('/downloads/deliveries/' . $delivery->id)->assertStatus(403);
    }

    public function test_an_unrelated_brand_cannot_download_work_files(): void
    {
        $brand = $this->user('finleap@example.com');
        $otherBrand = $this->user('codecraft@example.com');
        $creator = $this->user('priya@example.com');
        $campaign = $this->hiredCampaign($brand, $creator);

        Storage::disk('local')->put('deliveries/secret.pdf', 'private');

        $delivery = Delivery::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'file_path' => 'deliveries/secret.pdf',
            'file_name' => 'secret.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 7,
        ]);

        $this->actingAs($otherBrand)->get('/downloads/deliveries/' . $delivery->id)->assertStatus(403);
    }

    public function test_milestone_files_are_streamed_privately_to_the_brand_and_creator(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $outsider = $this->user('anmol@example.com');
        $campaign = $this->hiredCampaign($brand, $creator);

        Storage::disk('local')->put('deliverables/logo.ai', 'vector');

        $milestone = Milestone::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'title' => 'Logo',
            'status' => 'submitted',
            'order' => 1,
            'delivery_file' => 'deliverables/logo.ai',
            'delivery_file_name' => 'logo.ai',
        ]);

        $this->actingAs($creator)->get('/downloads/milestones/' . $milestone->id)->assertOk();
        $this->actingAs($brand)->get('/downloads/milestones/' . $milestone->id)->assertOk();
        $this->actingAs($outsider)->get('/downloads/milestones/' . $milestone->id)->assertStatus(403);
    }

    public function test_a_missing_private_file_returns_404_instead_of_leaking_a_path(): void
    {
        $brand = $this->user('finleap@example.com');
        $creator = $this->user('priya@example.com');
        $campaign = $this->hiredCampaign($brand, $creator);

        $delivery = Delivery::create([
            'campaign_id' => $campaign->id,
            'creator_id' => $creator->id,
            'file_path' => 'deliveries/gone.pdf',
            'file_name' => 'gone.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1,
        ]);

        $this->actingAs($brand)->get('/downloads/deliveries/' . $delivery->id)->assertStatus(404);
    }
}
