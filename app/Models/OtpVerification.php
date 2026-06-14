<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtpVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone', 'otp_code', 'tracking_pin', 'purpose', 'expires_at', 'verified_at',
    ];

    protected $casts = [
        'expires_at'  => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }

    public function isValid(string $code): bool
    {
        return !$this->isExpired() && !$this->isVerified() && $this->otp_code === $code;
    }

    public function isLoginPurpose(): bool
    {
        return $this->purpose === 'login';
    }

    public function isCheckoutPurpose(): bool
    {
        return $this->purpose === 'checkout';
    }

    /**
     * Generate a unique 8-character alphanumeric tracking PIN.
     */
    public static function generateTrackingPin(): string
    {
        do {
            // Format: 2 letters + 2 numbers + 2 letters + 2 numbers → e.g. PU3A92BX
            $pin = strtoupper(
                substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ'), 0, 2)
                . rand(10, 99)
                . substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ'), 0, 2)
                . rand(10, 99)
            );
        } while (self::where('tracking_pin', $pin)->exists());

        return $pin;
    }

    /**
     * Generate a random 6-digit OTP code.
     */
    public static function generateOtpCode(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }
}
