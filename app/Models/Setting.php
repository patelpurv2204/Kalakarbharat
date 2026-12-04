<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Request-local cache so repeated reads do not hit the database. */
    private static array $cache = [];

    public static function get(string $key, ?string $default = null): ?string
    {
        if (! array_key_exists($key, self::$cache)) {
            self::$cache[$key] = static::query()->where('key', $key)->value('value');
        }

        return self::$cache[$key] ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$cache[$key] = $value;
    }

    public static function flush(): void
    {
        self::$cache = [];
    }

    /**
     * Whether the platform fee is shown to creators and brands.
     */
    public static function platformFeeVisible(): bool
    {
        return self::get('show_platform_fee', '1') !== '0';
    }
}
