<?php

namespace Tests\Feature;

use App\Mail\PlatformMail;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminMailSettingsTest extends TestCase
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

    private function admin(): User
    {
        return User::where('email', 'admin@example.com')->firstOrFail();
    }

    private function smtpPayload(array $overrides = []): array
    {
        return array_merge([
            'section' => 'mail',
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.example.com',
            'mail_port' => 587,
            'mail_encryption' => 'tls',
            'mail_username' => 'mailer@example.com',
            'mail_password' => 'super-secret-app-password',
            'mail_from_address' => 'no-reply@example.com',
            'mail_from_name' => 'Kalakar Bharat',
        ], $overrides);
    }

    public function test_the_mail_service_card_renders_for_an_admin(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Mail Service')
            ->assertSee('SMTP host')
            ->assertSee('Send test email');
    }

    public function test_saving_smtp_details_stores_them_and_encrypts_the_password(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload())
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        Setting::flush();

        $this->assertSame('smtp', Setting::get('mail_mailer'));
        $this->assertSame('smtp.example.com', Setting::get('mail_host'));
        $this->assertSame('587', Setting::get('mail_port'));
        $this->assertSame('tls', Setting::get('mail_encryption'));
        $this->assertSame('no-reply@example.com', Setting::get('mail_from_address'));
        $this->assertSame('Kalakar Bharat', Setting::get('mail_from_name'));

        $raw = DB::table('settings')->where('key', 'mail_password')->value('value');

        $this->assertNotSame('super-secret-app-password', $raw);
        $this->assertSame('super-secret-app-password', Crypt::decryptString($raw));
        $this->assertSame('super-secret-app-password', Setting::mailPassword());
    }

    public function test_the_saved_password_is_never_rendered_on_the_page(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload());

        $this->actingAs($this->admin())
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertDontSee('super-secret-app-password')
            ->assertSee('Saved — leave blank to keep it');
    }

    public function test_a_blank_password_field_keeps_the_saved_password(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload());

        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload([
                'mail_password' => '',
                'mail_host' => 'smtp2.example.com',
            ]))
            ->assertSessionHasNoErrors();

        Setting::flush();

        $this->assertSame('smtp2.example.com', Setting::get('mail_host'));
        $this->assertSame('super-secret-app-password', Setting::mailPassword());
    }

    public function test_the_password_can_be_removed_explicitly(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload());

        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload([
                'mail_password' => '',
                'mail_password_clear' => '1',
            ]));

        Setting::flush();

        $this->assertNull(Setting::get('mail_password'));
    }

    public function test_an_invalid_port_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload(['mail_port' => 70000]))
            ->assertSessionHasErrors('mail_port');

        Setting::flush();

        $this->assertNull(Setting::get('mail_host'));
    }

    public function test_saved_settings_override_the_runtime_mail_config(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload(['mail_encryption' => 'ssl', 'mail_port' => 465]));

        Setting::flush();
        Setting::applyMailConfig();

        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtp.example.com', config('mail.mailers.smtp.host'));
        $this->assertSame(465, config('mail.mailers.smtp.port'));
        $this->assertSame('mailer@example.com', config('mail.mailers.smtp.username'));
        $this->assertSame('super-secret-app-password', config('mail.mailers.smtp.password'));
        $this->assertSame('smtps', config('mail.mailers.smtp.scheme'));
        $this->assertSame('no-reply@example.com', config('mail.from.address'));
        $this->assertSame('Kalakar Bharat', config('mail.from.name'));
    }

    public function test_a_test_email_is_sent_through_the_saved_settings(): void
    {
        Mail::fake();

        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload());

        $this->actingAs($this->admin())
            ->post(route('admin.settings.test-mail'), ['test_email' => 'admin@example.com'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        Mail::assertSent(PlatformMail::class, function (PlatformMail $mail) {
            return $mail->hasTo('admin@example.com');
        });
    }

    public function test_a_test_email_is_refused_while_the_mailer_is_log(): void
    {
        Mail::fake();

        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload([
                'mail_mailer' => 'log',
            ]))
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin())
            ->post(route('admin.settings.test-mail'), ['test_email' => 'admin@example.com'])
            ->assertSessionHasErrors('test_email');

        Mail::assertNothingSent();
    }

    public function test_a_long_app_password_with_spaces_is_accepted_and_normalised(): void
    {
        // Longer than 255 characters, as a browser autofill or a long provider token can be.
        $password = str_repeat('abcd efgh ijkl mnop ', 20);

        $this->actingAs($this->admin())
            ->post(route('admin.settings.update'), $this->smtpPayload(['mail_password' => $password]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        Setting::flush();

        $this->assertSame(str_repeat('abcdefghijklmnop', 20), Setting::mailPassword());
    }
}
