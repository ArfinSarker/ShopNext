<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PlatformSetting extends Model
{
    use HasFactory;

    protected $table = 'platform_settings';

    protected $fillable = [
        'key',
        'value',
        'description',
        'group',
    ];

    protected static ?array $requestCache = null;

    protected static function booted(): void
    {
        static::saved(fn () => static::clearSettingsCache());
        static::deleted(fn () => static::clearSettingsCache());
        if (method_exists(static::class, 'restored')) {
            static::restored(fn () => static::clearSettingsCache());
        }
    }

    public static function clearSettingsCache(): void
    {
        static::$requestCache = null;
        if (app()->bound('platform_settings.memo')) {
            app()->forgetInstance('platform_settings.memo');
        }
        Cache::forget('platform_settings_all');
    }

    /**
     * Bulk/query-builder safe update that always invalidates cache.
     */
    public static function updateKeyed(array $values): void
    {
        foreach ($values as $key => $value) {
            static::where('key', $key)->update(['value' => $value]);
        }
        static::clearSettingsCache();
    }

    /**
     * Get a setting value by key with optional fallback.
     */
    public static function get(string $key, $default = null)
    {
        $all = static::getAllKeyed();
        return array_key_exists($key, $all) && $all[$key] !== null ? $all[$key] : $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, $value, ?string $description = null, string $group = 'general'): self
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => (string) $value,
                'description' => $description,
                'group' => $group,
            ]
        );
        static::clearSettingsCache();

        return $setting;
    }

    /**
     * Get all settings as key => value dictionary (per-request container memoized + shared cache).
     */
    public static function getAllKeyed(): array
    {
        if (app()->bound('platform_settings.memo')) {
            return app()->make('platform_settings.memo');
        }

        try {
            $all = Cache::remember('platform_settings_all', 300, function () {
                return static::pluck('value', 'key')->toArray();
            });
            app()->instance('platform_settings.memo', $all);
            return $all;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Get standard delivery charge inside Dhaka.
     */
    public static function getDeliveryFeeInside(): float
    {
        return (float) static::get('delivery_fee_inside', 60);
    }

    /**
     * Get standard delivery charge outside Dhaka.
     */
    public static function getDeliveryFeeOutside(): float
    {
        return (float) static::get('delivery_fee_outside', 120);
    }

    /**
     * Calculate delivery charge based on selected zone ('Dhaka' or 'Outside Dhaka').
     */
    public static function getDeliveryChargeForZone(?string $zone): float
    {
        return ($zone === 'Outside Dhaka')
            ? static::getDeliveryFeeOutside()
            : static::getDeliveryFeeInside();
    }
}
