<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PackageTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id', 'name', 'description',
        'min_pax', 'max_pax',
        'price_per_pax', 'price_max',
        'duration_days', 'duration_nights',
        'is_active', 'order',
    ];

    protected $casts = [
        'name'        => 'array',
        'description' => 'array',
        'is_active'   => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function inclusions(): HasMany
    {
        return $this->hasMany(PackageInclusion::class, 'tier_id')->orderBy('order');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class, 'tier_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'tier_id');
    }

    // ─── Accessors ────────────────────────────────────────────────

    public function getTranslatedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->name[$locale] ?? $this->name['en'] ?? '';
    }

    public function getPaxRangeLabelAttribute(): string
    {
        if ($this->min_pax === $this->max_pax) {
            return "{$this->min_pax} pax";
        }
        return "{$this->min_pax}–{$this->max_pax} pax";
    }

    /**
     * Get effective duration (tier override or package fallback).
     */
    public function getEffectiveDurationDaysAttribute(): int
    {
        return $this->duration_days ?? $this->package->duration_days;
    }

    public function getEffectiveDurationNightsAttribute(): int
    {
        return $this->duration_nights ?? $this->package->duration_nights;
    }

    /**
     * Price display string. e.g. "IDR 5,850,000" or "IDR 8,500,000 – 9,500,000"
     */
    public function getPriceDisplayAttribute(): string
    {
        $from = 'IDR ' . number_format($this->price_per_pax, 0, ',', '.');
        if ($this->price_max) {
            $to = number_format($this->price_max, 0, ',', '.');
            return "{$from} – {$to}";
        }
        return $from;
    }
}
