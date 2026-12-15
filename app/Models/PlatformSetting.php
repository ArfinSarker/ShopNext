<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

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

    /**
     * Get a setting value by key with optional fallback.
     */
    public static function get(string $key, $default = null)
    {
        try {
            if (!Schema::hasTable('platform_settings')) {
                return $default;
            }
            $setting = static::where('key', $key)->first();
            return $setting !== null && $setting->value !== null ? $setting->value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, $value, ?string $description = null, string $group = 'general'): self
    {
        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => (string) $value,
                'description' => $description,
                'group' => $group,
            ]
        );
    }

    /**
     * Get all settings as key => value dictionary.
     */
    public static function getAllKeyed(): array
    {
        try {
            if (!Schema::hasTable('platform_settings')) {
                return [];
            }
            return static::pluck('value', 'key')->toArray();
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
