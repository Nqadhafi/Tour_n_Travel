<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'tagline', 'description', 'highlights',
        'duration_days', 'duration_nights', 'min_pax', 'max_pax_per_day',
        'price_from', 'thumbnail', 'meta_title', 'meta_description',
        'is_active', 'is_featured', 'order',
    ];

    protected $casts = [
        'name'             => 'array',
        'tagline'          => 'array',
        'description'      => 'array',
        'highlights'       => 'array',
        'meta_title'       => 'array',
        'meta_description' => 'array',
        'is_active'        => 'boolean',
        'is_featured'      => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function days(): HasMany
    {
        return $this->hasMany(PackageDay::class)->orderBy('day_number');
    }

    public function tiers(): HasMany
    {
        return $this->hasMany(PackageTier::class)->orderBy('order');
    }

    public function activeTiers(): HasMany
    {
        return $this->hasMany(PackageTier::class)
                    ->where('is_active', true)
                    ->orderBy('order');
    }

    public function inclusions(): HasMany
    {
        return $this->hasMany(PackageInclusion::class)->orderBy('order');
    }

    public function sharedInclusions(): HasMany
    {
        return $this->hasMany(PackageInclusion::class)
                    ->whereNull('tier_id')
                    ->orderBy('order');
    }

    public function quotas(): HasMany
    {
        return $this->hasMany(PackageQuota::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class)->orderBy('order');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // ─── Accessors ────────────────────────────────────────────────

    public function getTranslatedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->name[$locale] ?? $this->name['en'] ?? '';
    }

    public function getTranslatedDescriptionAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->description[$locale] ?? $this->description['en'] ?? '';
    }

    public function getTranslatedTaglineAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->tagline[$locale] ?? $this->tagline['en'] ?? '';
    }

    public function getDurationLabelAttribute(): string
    {
        $d = $this->duration_days;
        $n = $this->duration_nights;
        if ($n === 0) return "{$d}D";
        return "{$d}D{$n}N";
    }

    // ─── Helpers ──────────────────────────────────────────────────

    /**
     * Get the applicable tier for a given pax count.
     * Returns the first active tier whose min_pax <= $paxCount <= max_pax.
     */
    public function getTierForPax(int $paxCount): ?PackageTier
    {
        return $this->activeTiers()
                    ->where('min_pax', '<=', $paxCount)
                    ->where('max_pax', '>=', $paxCount)
                    ->first();
    }

    /**
     * Check available quota on a given date.
     * Returns remaining slots, or null if no quota record (unlimited).
     */
    public function getAvailableQuota(string $date): ?int
    {
        $quota = $this->quotas()->where('date', $date)->first();

        if (!$quota) {
            return $this->max_pax_per_day; // fallback to package default
        }

        if ($quota->is_blocked) {
            return 0;
        }

        return max(0, $quota->max_quota - $quota->booked_quota);
    }

    /**
     * Recalculate and cache price_from from active tiers.
     */
    public function syncPriceFrom(): void
    {
        $minPrice = $this->activeTiers()->min('price_per_pax');
        $this->update(['price_from' => $minPrice ?? 0]);
    }
}
