<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageQuota extends Model
{
    use HasFactory;

    protected $fillable = ['package_id', 'date', 'max_quota', 'booked_quota', 'is_blocked', 'notes'];

    protected $casts = [
        'date'       => 'date',
        'is_blocked' => 'boolean',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function getRemainingAttribute(): int
    {
        if ($this->is_blocked) return 0;
        return max(0, $this->max_quota - $this->booked_quota);
    }

    public function isAvailable(int $paxCount = 1): bool
    {
        return !$this->is_blocked && $this->remaining >= $paxCount;
    }

    public function getFillPercentageAttribute(): int
    {
        if ($this->max_quota === 0) return 100;
        return (int) round(($this->booked_quota / $this->max_quota) * 100);
    }
}
