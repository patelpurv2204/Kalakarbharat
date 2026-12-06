<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PayoutProfileTest extends TestCase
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

    public function test_upi_details_are_saved_and_submitted_for_kyc(): void
    {
        $creator = $this->user('priya@example.com');

        $this->actingAs($creator)->post('/creator/payouts/method', [
            'payout_method' => 'upi',
            'payout_upi' => 'priya@okhdfcbank',
            'pan' => 'abcde1234f',
        ])->assertSessionHasNoErrors();

        $creator->refresh();
        $this->assertSame('upi', $creator->payout_method);
        $this->assertSame('priya@okhdfcbank', $creator->payout_upi);
        $this->assertSame('ABCDE1234F', $creator->pan);
        $this->assertSame('submitted', $creator->kyc_status);
        $this->assertNull($creator->payout_verified_at);
    }

    public function test_bank_account_number_and_pan_are_encrypted_at_rest(): void
    {
        $creator = $this->user('priya@example.com');

        $this->actingAs($creator)->post('/creator/payouts/method', [
            'payout_method' => 'bank',
            'payout_account_name' => 'Priya Sharma',
            'payout_account_number' => '123456789012',
            'payout_ifsc' => 'HDFC0001234',
            'pan' => 'ABCDE1234F',
        ])->assertSessionHasNoErrors();

        $raw = DB::table('users')->where('id', $creator->id)->first();
        $this->assertNotSame('123456789012', $raw->payout_account_number);
        $this->assertNotSame('ABCDE1234F', $raw->pan);

        $creator->refresh();
        $this->assertSame('123456789012', $creator->payout_account_number);
        $this->assertSame('ABCDE1234F', $creator->pan);
        $this->assertTrue($creator->hasPayoutDetails());

        // The creator's own summary stays masked.
        $this->assertStringNotContainsString('123456789012', (string) $creator->payoutSummary());
        $this->assertStringContainsString('9012', (string) $creator->payoutSummary());
    }

    public function test_invalid_destinations_are_rejected(): void
    {
        $creator = $this->user('priya@example.com');

        $this->actingAs($creator)->post('/creator/payouts/method', [
            'payout_method' => 'upi',
            'payout_upi' => 'not-a-upi',
        ])->assertSessionHasErrors('payout_upi');

        $this->actingAs($creator)->post('/creator/payouts/method', [
            'payout_method' => 'bank',
            'payout_account_name' => 'Priya',
            'payout_account_number' => '123',
            'payout_ifsc' => 'BADIFSC',
        ])->assertSessionHasErrors(['payout_account_number', 'payout_ifsc']);

        $this->actingAs($creator)->post('/creator/payouts/method', [
            'payout_method' => 'upi',
            'payout_upi' => 'priya@okhdfcbank',
            'pan' => '12345',
        ])->assertSessionHasErrors('pan');

        $this->assertNull($creator->fresh()->payout_upi);
    }

    public function test_changing_details_clears_an_earlier_verification(): void
    {
        $creator = $this->user('priya@example.com');
        $admin = $this->user('admin@example.com');

        $creator->forceFill([
            'payout_method' => 'upi',
            'payout_upi' => 'priya@okhdfcbank',
            'kyc_status' => 'verified',
            'payout_verified_at' => now(),
            'payout_verified_by' => $admin->id,
        ])->save();

        $this->actingAs($creator)->post('/creator/payouts/method', [
            'payout_method' => 'upi',
            'payout_upi' => 'someoneelse@okicici',
        ])->assertSessionHasNoErrors();

        $creator->refresh();
        $this->assertSame('submitted', $creator->kyc_status);
        $this->assertNull($creator->payout_verified_at);
    }

    public function test_an_admin_with_kyc_permission_can_verify_a_creator(): void
    {
        $creator = $this->user('priya@example.com');
        $admin = $this->user('admin@example.com');

        $creator->forceFill([
            'payout_method' => 'upi',
            'payout_upi' => 'priya@okhdfcbank',
            'kyc_status' => 'submitted',
        ])->save();

        $this->actingAs($admin)->get('/admin/kyc')
            ->assertStatus(200)
            ->assertSee('priya@okhdfcbank');

        $this->actingAs($admin)->post('/admin/kyc/'.$creator->id, [
            'status' => 'verified',
            'note' => 'Checked against bank statement.',
        ])->assertSessionHasNoErrors();

        $creator->refresh();
        $this->assertSame('verified', $creator->kyc_status);
        $this->assertNotNull($creator->payout_verified_at);
        $this->assertSame($admin->id, $creator->payout_verified_by);
        $this->assertTrue(Notification::where('user_id', $creator->id)->where('type', 'payment')->exists());
    }

    public function test_a_support_admin_without_kyc_permission_is_blocked(): void
    {
        $creator = $this->user('priya@example.com');

        $support = User::create([
            'name' => 'Support Admin',
            'email' => 'support@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_role' => 'support',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $this->actingAs($support)->get('/admin/kyc')->assertStatus(403);

        $this->actingAs($support)->post('/admin/kyc/'.$creator->id, [
            'status' => 'verified',
        ])->assertStatus(403);

        $this->assertSame('none', $creator->fresh()->kyc_status);
    }

    public function test_a_creator_cannot_open_the_admin_kyc_screen(): void
    {
        $this->actingAs($this->user('priya@example.com'))->get('/admin/kyc')->assertStatus(403);
    }
}
