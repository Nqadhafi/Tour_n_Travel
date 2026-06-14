<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['package_id', 'image_path', 'thumbnail_path', 'caption', 'order', 'is_cover'];

    protected $casts = [
        'caption'  => 'array',
        'is_cover' => 'boolean',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function getTranslatedCaptionAttribute(): ?string
    {
        if (!$this->caption) return null;
        $locale = app()->getLocale();
        return $this->caption[$locale] ?? $this->caption['en'] ?? null;
    }
}
