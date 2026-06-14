<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id', 'package_id', 'tier_id',
        'travel_date', 'pax_count', 'unit_price', 'subtotal', 'expires_at',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'expires_at'  => 'datetime',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(PackageTier::class, 'tier_id');
    }

    public function scopeActive($query)
    {
        return $query->where('expires_at', '>', now());
    }

    public function scopeForSession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
}
