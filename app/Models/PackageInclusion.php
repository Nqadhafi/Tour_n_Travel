<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageInclusion extends Model
{
    use HasFactory;

    protected $fillable = ['package_id', 'tier_id', 'type', 'content', 'icon', 'order'];

    protected $casts = [
        'content' => 'array',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(PackageTier::class, 'tier_id');
    }

    public function getTranslatedContentAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->content[$locale] ?? $this->content['en'] ?? '';
    }

    public function isShared(): bool
    {
        return $this->tier_id === null;
    }
}
