<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id', 'day_number', 'title', 'description',
        'activities', 'meals_included', 'accommodation', 'image',
    ];

    protected $casts = [
        'title'          => 'array',
        'description'    => 'array',
        'activities'     => 'array',
        'meals_included' => 'array',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function getTranslatedTitleAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->title[$locale] ?? $this->title['en'] ?? '';
    }

    public function getTranslatedDescriptionAttribute(): ?string
    {
        if (!$this->description) return null;
        $locale = app()->getLocale();
        return $this->description[$locale] ?? $this->description['en'] ?? null;
    }

    /**
     * Check if this day uses time-based activities (has 'time' keys set).
     */
    public function isTimeBased(): bool
    {
        if (empty($this->activities)) return false;
        return isset($this->activities[0]['time']) && $this->activities[0]['time'] !== null;
    }
}
