<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Model
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'nationality',
        'wa_verified_at',
    ];

    protected $casts = [
        'wa_verified_at' => 'datetime',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeVerified($query)
    {
        return $query->whereNotNull('wa_verified_at');
    }

    // ─── Helpers ──────────────────────────────────────────────────

    public function isWaVerified(): bool
    {
        return $this->wa_verified_at !== null;
    }
}
