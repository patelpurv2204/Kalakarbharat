<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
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
        'manager' => ['dashboard', 'users', 'user-details', 'categories', 'reports'],
        'finance' => ['dashboard', 'users', 'user-details', 'payouts', 'payout-requests', 'reports'],
        'support' => ['dashboard', 'users', 'user-details', 'reports'],
    ];

    /**
     * Every admin page a super admin can tick on or off for an admin.
     * Keys match the permission names used by the admin.can middleware.
     */
    public const ADMIN_SECTIONS = [
        'dashboard' => 'Dashboard overview',
        'users' => 'Manage Users',
        'user-details' => 'User profiles (included with Manage Users)',
        'categories' => 'Categories / Crafts',
        'reports' => 'Reports & Individual Reports',
        'payouts' => 'Escrow Payouts',
        'payout-requests' => 'Payout Requests',
        'settings' => 'Platform Settings',
    ];

    /**
     * Canonical social/profile link fields stored on the user row.
     */
    public const SOCIAL_FIELDS = [
        'website', 'instagram', 'twitter', 'linkedin', 'youtube',
        'facebook', 'tiktok', 'behance', 'dribbble', 'github',
    ];

    /**
     * Accepted input aliases that map to a canonical social field.
     */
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
        'bio', 'location', 'pincode', 'company_name', 'company_stage', 'is_active', 'last_seen_at',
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
    ];

    // --- Relationships ---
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

    // --- Helpers ---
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

    /**
     * Admins created before sub-roles existed count as super admins.
     */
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

    /**
     * Pages the super admin ticked for this admin, or null when the admin
     * still follows the preset of their admin_role.
     */
    public function customAdminPermissions(): ?array
    {
        $permissions = $this->admin_permissions;

        if (! is_array($permissions) || $permissions === []) {
            return null;
        }

        return array_values(array_intersect($permissions, array_keys(self::ADMIN_SECTIONS)));
    }

    /**
     * Effective page list: a super admin sees everything, a customised admin
     * sees exactly the ticked pages, everyone else follows their role preset.
     */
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

    /**
     * Lifetime money released to this creator by the platform.
     */
    public function releasedEarnings(): float
    {
        return round((float) $this->earnedPayments()->where('status', 'released')->sum('net'), 2);
    }

    /**
     * Money the creator can still withdraw: released earnings minus every
     * payout already requested, approved or paid.
     */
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

    /**
     * True when both users share the same pincode (area).
     */
    public function hasSamePincode(?string $pincode): bool
    {
        return $this->pincode !== null && $pincode !== null && $this->pincode === $pincode;
    }

    public function touchLastSeen(): void
    {
        $this->update(['last_seen_at' => now()]);
    }

    /**
     * True once the creator has at least the minimum withdrawable balance.
     */
    public function canRequestPayout(): bool
    {
        return $this->isCreator() && $this->availableBalance() >= PayoutRequest::MIN_AMOUNT;
    }

    /**
     * Normalised social/profile links, combining the dedicated columns with
     * anything stored in the flexible social_links JSON column.
     */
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

        // Only canonical platforms are shown, so stray aliases never render.
        $links = array_intersect_key($links, array_flip(self::SOCIAL_FIELDS));

        return array_filter(array_map(fn ($value) => self::normaliseSocialUrl($value), $links));
    }

    /**
     * Make a typed handle/link safe to use as an href: strip any username
     * prefix and add https:// when the scheme is missing.
     */
    public static function normaliseSocialUrl(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        // A bare @handle is not a URL, so leave it off the profile.
        if (str_starts_with($value, '@')) {
            return null;
        }

        if (! preg_match('#^[a-z][a-z0-9+.-]*://#i', $value)) {
            $value = 'https://' . ltrim($value, '/');
        }

        return $value;
    }

    /**
     * Map an incoming social input to its canonical field name.
     */
    public static function canonicalSocialField(string $key): ?string
    {
        if (in_array($key, self::SOCIAL_FIELDS, true)) {
            return $key;
        }

        return self::SOCIAL_ALIASES[$key] ?? null;
    }

    /**
     * Turn submitted social inputs (canonical names, aliases or a nested
     * social_links array) into saveable model attributes.
     */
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
}
