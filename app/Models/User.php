<?php

namespace App\Models;

use App\Casts\EncryptedOrPlain;
use App\Mail\EmailVerificationMail;
use App\Mail\PasswordResetMail;
use App\Support\Mailer;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\URL;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * Admin sub-roles. A super admin assigns one to every other admin.
     */
    public const ADMIN_ROLES = [
        'super_admin' => 'Super Admin',
        'manager' => 'Manager',
        'finance' => 'Finance',
        'support' => 'Support',
    ];

    /**
     * Which admin sections each role may open. super_admin sees everything.
     */
    public const ADMIN_PERMISSIONS = [
        'super_admin' => ['*'],
        'manager' => ['dashboard', 'users', 'user-details', 'categories', 'reports', 'kyc'],
        'finance' => ['dashboard', 'users', 'user-details', 'payouts', 'payout-requests', 'reports', 'kyc'],
        'support' => ['dashboard', 'users', 'user-details', 'reports'],
    ];

    /**
     * Every admin page a super admin can tick on or off for an admin.
     */
    public const ADMIN_SECTIONS = [
        'dashboard' => 'Dashboard overview',
        'users' => 'Manage Users',
        'user-details' => 'User profiles (included with Manage Users)',
        'categories' => 'Categories / Crafts',
        'reports' => 'Reports & Individual Reports',
        'payouts' => 'Escrow Payouts',
        'payout-requests' => 'Payout Requests',
        'kyc' => 'KYC Review',
        'settings' => 'Platform Settings',
    ];

    public const SOCIAL_FIELDS = [
        'website', 'instagram', 'twitter', 'linkedin', 'youtube',
        'facebook', 'tiktok', 'behance', 'dribbble', 'github',
    ];

    public const SOCIAL_ALIASES = [
        'portfolio' => 'website', 'portfolio_url' => 'website', 'website_url' => 'website',
        'site' => 'website', 'url' => 'website',
        'x' => 'twitter', 'x_url' => 'twitter', 'twitter_url' => 'twitter',
        'instagram_url' => 'instagram', 'linkedin_url' => 'linkedin',
        'youtube_url' => 'youtube', 'youtube_channel' => 'youtube',
        'facebook_url' => 'facebook', 'tiktok_url' => 'tiktok',
        'behance_url' => 'behance', 'dribbble_url' => 'dribbble', 'github_url' => 'github',
    ];

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role', 'admin_role', 'admin_permissions', 'craft', 'level', 'avatar',
        'kaam_count', 'rating', 'avatar_color_1', 'avatar_color_2',
        'bio', 'location', 'pincode', 'payout_method', 'payout_upi', 'payout_account_name',
        'payout_account_number', 'payout_ifsc', 'pan', 'kyc_status', 'kyc_note',
        'digest_opt_in', 'notification_sound', 'push_notifications',
        'payout_verified_at', 'payout_verified_by',
        'company_name', 'company_stage', 'is_active', 'last_seen_at',
        'website', 'instagram', 'twitter', 'linkedin', 'youtube', 'facebook', 'tiktok',
        'behance', 'dribbble', 'github', 'social_links',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'rating' => 'float',
        'is_active' => 'boolean',
        'last_seen_at' => 'datetime',
        'social_links' => 'array',
        'admin_permissions' => 'array',
        'payout_account_number' => EncryptedOrPlain::class,
        'pan' => EncryptedOrPlain::class,
        'kyc_reviewed_at' => 'datetime',
        'payout_verified_at' => 'datetime',
        'digest_opt_in' => 'boolean',
        'notification_sound' => 'boolean',
        'push_notifications' => 'boolean',
    ];

    public function createdCampaigns()
    {
        return $this->hasMany(Campaign::class, 'brand_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'creator_id');
    }

    public function earnedPayments()
    {
        return $this->hasMany(Payment::class, 'creator_id');
    }

    public function spentPayments()
    {
        return $this->hasMany(Payment::class, 'brand_id');
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class, 'creator_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'creator_id');
    }

    public function reviewsWritten()
    {
        return $this->hasMany(Review::class, 'brand_id');
    }

    public function payoutRequests()
    {
        return $this->hasMany(PayoutRequest::class);
    }

    public function payoutVerifiedBy()
    {
        return $this->belongsTo(User::class, 'payout_verified_by');
    }

    public function kycReviewedBy()
    {
        return $this->belongsTo(User::class, 'kyc_reviewed_by');
    }

    public function notificationPreferences()
    {
        return $this->hasMany(NotificationPreference::class);
    }

    public function pushSubscriptions()
    {
        return $this->hasMany(PushSubscription::class);
    }

    public function kycStatusLabel(): string
    {
        return match ($this->kyc_status) {
            'submitted' => 'Submitted',
            'verified' => 'Verified',
            'rejected' => 'Rejected',
            default => 'Not submitted',
        };
    }

    public function kycBadge(): string
    {
        return match ($this->kyc_status) {
            'verified' => 'success',
            'rejected' => 'danger',
            'submitted' => 'warning',
            default => 'muted',
        };
    }

    public function isCreator(): bool
    {
        return $this->role === 'creator';
    }

    public function isBrand(): bool
    {
        return $this->role === 'brand';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function adminRole(): string
    {
        return $this->admin_role ?: 'super_admin';
    }

    public function adminRoleLabel(): string
    {
        return self::ADMIN_ROLES[$this->adminRole()] ?? 'Admin';
    }

    public function isSuperAdmin(): bool
    {
        return $this->isAdmin() && $this->adminRole() === 'super_admin';
    }

    public function customAdminPermissions(): ?array
    {
        $permissions = $this->admin_permissions;

        if (! is_array($permissions) || $permissions === []) {
            return null;
        }

        $permissions = array_map(
            fn ($permission) => $permission === 'payout-requests' ? 'payouts' : $permission,
            $permissions
        );

        return array_values(array_unique(array_intersect($permissions, array_keys(self::ADMIN_SECTIONS))));
    }

    public function adminPermissions(): array
    {
        if (! $this->isAdmin()) {
            return [];
        }

        if ($this->isSuperAdmin()) {
            return array_keys(self::ADMIN_SECTIONS);
        }

        $custom = $this->customAdminPermissions();

        if ($custom !== null) {
            return $custom;
        }

        $allowed = self::ADMIN_PERMISSIONS[$this->adminRole()] ?? [];

        return array_keys(array_filter(
            self::ADMIN_SECTIONS,
            fn (string $label, string $key) => in_array('*', $allowed, true) || in_array($key, $allowed, true),
            ARRAY_FILTER_USE_BOTH
        ));
    }

    public function canAdmin(string $permission): bool
    {
        if (! $this->isAdmin()) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        $custom = $this->customAdminPermissions();

        if ($custom !== null) {
            return in_array($permission, $custom, true);
        }

        $allowed = self::ADMIN_PERMISSIONS[$this->adminRole()] ?? [];

        return in_array('*', $allowed, true) || in_array($permission, $allowed, true);
    }

    public function releasedEarnings(): float
    {
        return round((float) $this->earnedPayments()->where('status', 'released')->sum('net'), 2);
    }

    public function availableBalance(): float
    {
        return round(max(0, $this->releasedEarnings() - PayoutRequest::reservedFor($this->id)), 2);
    }

    public function getAvatarInitial(): string
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at && $this->last_seen_at->diffInSeconds(now()) < 60;
    }

    public function hasSamePincode(?string $pincode): bool
    {
        return $this->pincode !== null && $pincode !== null && $this->pincode === $pincode;
    }

    public function touchLastSeen(): void
    {
        $this->update(['last_seen_at' => now()]);
    }

    public function canRequestPayout(): bool
    {
        return $this->isCreator() && $this->hasPayoutDetails() && $this->availableBalance() >= PayoutRequest::MIN_AMOUNT;
    }

    public function hasPayoutDetails(): bool
    {
        if ($this->payout_method === 'upi') {
            return filled($this->payout_upi);
        }

        if ($this->payout_method === 'bank') {
            return filled($this->payout_account_name)
                && filled($this->payout_account_number)
                && filled($this->payout_ifsc);
        }

        return false;
    }

    public function hasVerifiedPayoutDetails(): bool
    {
        return $this->hasPayoutDetails() && $this->payout_verified_at !== null;
    }

    public function payoutDetailsFull(): ?string
    {
        if (! $this->hasPayoutDetails()) {
            return null;
        }

        if ($this->payout_method === 'upi') {
            return 'UPI · '.$this->payout_upi;
        }

        return 'Bank · '.$this->payout_account_name
            .' · A/C '.$this->payout_account_number
            .' · IFSC '.strtoupper((string) $this->payout_ifsc);
    }

    public function payoutDetailFields(): array
    {
        if (! $this->hasPayoutDetails()) {
            return [];
        }

        if ($this->payout_method === 'upi') {
            return ['Method' => 'UPI', 'UPI ID' => $this->payout_upi];
        }

        return [
            'Method' => 'Bank transfer',
            'Account holder' => $this->payout_account_name,
            'Account number' => $this->payout_account_number,
            'IFSC' => strtoupper((string) $this->payout_ifsc),
        ];
    }

    public function payoutSummary(): ?string
    {
        if (! $this->hasPayoutDetails()) {
            return null;
        }

        if ($this->payout_method === 'upi') {
            return 'UPI · '.$this->payout_upi;
        }

        $account = (string) $this->payout_account_number;
        $masked = strlen($account) > 4 ? str_repeat('•', strlen($account) - 4).substr($account, -4) : $account;

        return 'Bank · '.$this->payout_account_name.' · A/C '.$masked.' · '.strtoupper((string) $this->payout_ifsc);
    }

    public function socialAccounts(): array
    {
        $links = is_array($this->social_links) ? $this->social_links : [];

        foreach (self::SOCIAL_FIELDS as $field) {
            if ($this->{$field} && ! isset($links[$field])) {
                $links[$field] = $this->{$field};
            }
        }

        foreach (self::SOCIAL_ALIASES as $alias => $field) {
            if (isset($links[$alias]) && ! isset($links[$field])) {
                $links[$field] = $links[$alias];
            }
        }

        $links = array_filter($links, fn ($value) => filled($value));
        $links = array_intersect_key($links, array_flip(self::SOCIAL_FIELDS));

        return array_filter(array_map(fn ($value) => self::normaliseSocialUrl($value), $links));
    }

    public static function normaliseSocialUrl(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        if (str_starts_with($value, '@')) {
            return null;
        }

        if (! preg_match('#^[a-z][a-z0-9+.-]*://#i', $value)) {
            $value = 'https://'.ltrim($value, '/');
        }

        return $value;
    }

    public static function canonicalSocialField(string $key): ?string
    {
        if (in_array($key, self::SOCIAL_FIELDS, true)) {
            return $key;
        }

        return self::SOCIAL_ALIASES[$key] ?? null;
    }

    public static function socialDataFromInput(array $input): array
    {
        $values = [];

        foreach (self::SOCIAL_FIELDS as $field) {
            if (array_key_exists($field, $input)) {
                $values[$field] = $input[$field];
            }
        }

        foreach (self::SOCIAL_ALIASES as $alias => $field) {
            if (filled($input[$alias] ?? null) && ! isset($values[$field])) {
                $values[$field] = $input[$alias];
            }
        }

        $extra = [];

        if (isset($input['social_links']) && is_array($input['social_links'])) {
            foreach ($input['social_links'] as $key => $value) {
                if (! filled($value)) {
                    continue;
                }

                $field = self::canonicalSocialField((string) $key);

                if ($field) {
                    $values[$field] ??= $value;
                } else {
                    $extra[$key] = $value;
                }
            }
        }

        $data = [];
        $stored = $extra;

        foreach (self::SOCIAL_FIELDS as $field) {
            $data[$field] = self::normaliseSocialUrl($values[$field] ?? null);

            if ($data[$field]) {
                $stored[$field] = $data[$field];
            }
        }

        $data['social_links'] = $stored ?: null;

        return $data;
    }

    public function unreadNotificationCount(): int
    {
        if (! $this->id) {
            return 0;
        }

        return (int) Notification::forUser($this->id)->unread()->count();
    }

    /**
     * While the platform-wide switch is off, every account counts as verified
     * so no page is gated and no verification prompts are shown.
     */
    public function hasVerifiedEmail(): bool
    {
        return ! Setting::emailVerificationEnabled() || parent::hasVerifiedEmail();
    }

    /**
     * Branded verification email instead of Laravel's stock notification.
     */
    public function sendEmailVerificationNotification(): void
    {
        if (! Setting::emailVerificationEnabled()) {
            return;
        }

        $minutes = Setting::emailVerificationLinkMinutes();

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes($minutes),
            ['id' => $this->getKey(), 'hash' => sha1($this->getEmailForVerification())]
        );

        // Sent immediately (not queued) so a missing queue worker can never
        // leave a new account without a verification link.
        Mailer::deliver($this, new EmailVerificationMail($this->name, $url, $minutes), queue: false);
    }

    /**
     * Branded password reset email instead of Laravel's stock notification.
     */
    public function sendPasswordResetNotification($token): void
    {
        $url = url(route('password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ], false));

        Mailer::deliver($this, new PasswordResetMail($this->name, $url));
    }
}
