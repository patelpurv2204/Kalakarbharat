<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Request-local snapshot so repeated reads do not hit the database. */
    private static ?array $values = null;

    /**
     * Every saved setting in one query.
     *
     * @return array<string, ?string>
     */
    private static function values(): array
    {
        return self::$values ??= static::query()->pluck('value', 'key')->all();
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return self::values()[$key] ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);

        if (self::$values !== null) {
            self::$values[$key] = $value;
        }
    }

    public static function flush(): void
    {
        self::$values = null;
    }

    /**
     * Whether the platform fee is shown to creators and brands.
     */
    public static function platformFeeVisible(): bool
    {
        return self::get('show_platform_fee', '1') !== '0';
    }

    /**
     * Whether new accounts must confirm their email address. A value saved in
     * the admin settings wins; without one the env default applies.
     */
    public static function emailVerificationEnabled(): bool
    {
        $value = self::get('email_verification_enabled');

        return $value === null
            ? (bool) config('app.email_verification', true)
            : $value !== '0';
    }

    /**
     * How long a verification link stays valid, in minutes.
     */
    public static function emailVerificationLinkMinutes(): int
    {
        return max(5, (int) (self::get('email_verification_link_minutes') ?: 60));
    }

    /**
     * How many verification emails one account may request per hour.
     */
    public static function emailVerificationResendPerHour(): int
    {
        return max(1, (int) (self::get('email_verification_resend_per_hour') ?: 6));
    }

    /**
     * The mailer in use right now: an admin choice wins over the env default.
     */
    public static function mailerName(): string
    {
        $value = self::get('mail_mailer');

        return filled($value) ? $value : (string) config('mail.default');
    }

    public static function mailHost(): string
    {
        return (string) (self::get('mail_host') ?: config('mail.mailers.smtp.host'));
    }

    public static function mailPort(): int
    {
        return max(1, (int) (self::get('mail_port') ?: config('mail.mailers.smtp.port', 587)));
    }

    /**
     * One of "tls" (STARTTLS, usually port 587), "ssl" (port 465) or "none".
     */
    public static function mailEncryption(): string
    {
        $value = self::get('mail_encryption');

        return in_array($value, ['tls', 'ssl', 'none'], true) ? $value : 'tls';
    }

    public static function mailUsername(): string
    {
        return (string) (self::get('mail_username') ?: config('mail.mailers.smtp.username'));
    }

    /**
     * The saved SMTP password is encrypted at rest. Without a saved one the
     * env value (if any) is used, so existing installs keep working.
     */
    public static function mailPassword(): ?string
    {
        $value = self::get('mail_password');

        if (blank($value)) {
            $env = config('mail.mailers.smtp.password');

            return filled($env) ? (string) $env : null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (Throwable) {
            return null;
        }
    }

    public static function setMailPassword(?string $password): void
    {
        self::set('mail_password', filled($password) ? Crypt::encryptString($password) : null);
    }

    public static function mailPasswordSet(): bool
    {
        return filled(self::get('mail_password')) || filled(config('mail.mailers.smtp.password'));
    }

    public static function mailFromAddress(): string
    {
        return (string) (self::get('mail_from_address') ?: config('mail.from.address'));
    }

    public static function mailFromName(): string
    {
        return (string) (self::get('mail_from_name') ?: config('mail.from.name'));
    }

    /**
     * Fold the admin's saved mail settings into the runtime config, so every
     * Mail:: call in this request (or queue worker) uses them. Anything the
     * admin has not saved keeps its .env value.
     */
    public static function applyMailConfig(): void
    {
        $mailer = self::get('mail_mailer');

        if (filled($mailer)) {
            config(['mail.default' => $mailer]);
        }

        config([
            'mail.mailers.smtp.host' => self::mailHost(),
            'mail.mailers.smtp.port' => self::mailPort(),
            'mail.mailers.smtp.username' => self::mailUsername() ?: null,
            'mail.mailers.smtp.password' => self::mailPassword(),
            // Symfony picks the transport from the scheme: smtps = implicit SSL.
            'mail.mailers.smtp.scheme' => self::mailEncryption() === 'ssl' ? 'smtps' : 'smtp',
            'mail.from.address' => self::mailFromAddress(),
            'mail.from.name' => self::mailFromName(),
        ]);
    }
}
