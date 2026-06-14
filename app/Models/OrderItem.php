<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'package_id', 'tier_id',
        'package_name_snapshot', 'tier_name_snapshot',
        'duration_days_snapshot', 'duration_nights_snapshot',
        'travel_date', 'pax_count', 'unit_price', 'subtotal',
    ];

    protected $casts = [
        'package_name_snapshot' => 'array',
        'tier_name_snapshot'    => 'array',
        'travel_date'           => 'date',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(PackageTier::class, 'tier_id');
    }

    public function getPackageNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->package_name_snapshot[$locale]
            ?? $this->package_name_snapshot['en']
            ?? '';
    }

    public function getTierNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->tier_name_snapshot[$locale]
            ?? $this->tier_name_snapshot['en']
            ?? '';
    }

    public function getDurationLabelAttribute(): string
    {
        $d = $this->duration_days_snapshot;
        $n = $this->duration_nights_snapshot;
        if ($n === 0) return "{$d}D";
        return "{$d}D{$n}N";
    }
}
