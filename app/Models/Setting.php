<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['group', 'key', 'value', 'type', 'label', 'description'];

    protected $casts = [];

    // ─── Static Helpers ───────────────────────────────────────────

    /**
     * Get a setting value by key (cached for 24h).
     * Usage: Setting::get('app_name', 'Putra Tour Organizer')
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting:{$key}", 86400, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting?->typedValue() ?? $default;
        });
    }

    /**
     * Set a setting value and clear cache.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value) : (string) $value]
        );
        Cache::forget("setting:{$key}");
    }

    /**
     * Get all settings in a group as key => value array.
     */
    public static function getGroup(string $group): array
    {
        return Cache::remember("settings:group:{$group}", 86400, function () use ($group) {
            return static::where('group', $group)
                ->get()
                ->mapWithKeys(fn($s) => [$s->key => $s->typedValue()])
                ->toArray();
        });
    }

    /**
     * Clear all settings cache.
     */
    public static function clearCache(): void
    {
        $keys = static::pluck('key');
        foreach ($keys as $key) {
            Cache::forget("setting:{$key}");
        }
        $groups = ['general', 'contact', 'social', 'payment', 'whatsapp', 'mail', 'seo', 'appearance'];
        foreach ($groups as $group) {
            Cache::forget("settings:group:{$group}");
        }
    }

    /**
     * Return value cast to the appropriate PHP type.
     */
    public function typedValue(): mixed
    {
        return match ($this->type) {
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'number'  => is_numeric($this->value) ? (float) $this->value : null,
            'json'    => json_decode($this->value, true),
            default   => $this->value,
        };
    }
}
