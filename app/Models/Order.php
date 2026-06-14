<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_code', 'tracking_pin', 'customer_id',
        'customer_name', 'customer_phone', 'customer_email', 'nationality',
        'arrival_date', 'flight_number', 'arrival_time', 'hotel_name',
        'preferred_language', 'special_request', 'special_occasion', 'service_addons',
        'subtotal', 'dp_percentage', 'dp_amount', 'total_amount', 'paid_amount',
        'payment_type', 'payment_status',
        'midtrans_order_id', 'midtrans_snap_token',
        'status', 'notes',
        'wa_notif_sent_at', 'confirmed_at', 'completed_at',
    ];

    protected $casts = [
        'arrival_date'     => 'date',
        'arrival_time'     => 'datetime:H:i',
        'service_addons'   => 'array',
        'wa_notif_sent_at' => 'datetime',
        'confirmed_at'     => 'datetime',
        'completed_at'     => 'datetime',
    ];

    protected $hidden = ['midtrans_snap_token'];

    // ─── Relationships ────────────────────────────────────────────

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopePending($query)     { return $query->where('status', 'pending'); }
    public function scopeConfirmed($query)   { return $query->where('status', 'confirmed'); }
    public function scopeCompleted($query)   { return $query->where('status', 'completed'); }
    public function scopeCancelled($query)   { return $query->where('status', 'cancelled'); }
    public function scopePaid($query)        { return $query->where('payment_status', 'paid'); }
    public function scopeUnpaid($query)      { return $query->where('payment_status', 'unpaid'); }

    // ─── Helpers ──────────────────────────────────────────────────

    public function getRemainingAmountAttribute(): int
    {
        return max(0, $this->total_amount - $this->paid_amount);
    }

    public function isFullyPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isDpPaid(): bool
    {
        return $this->payment_status === 'dp_paid';
    }

    public function hasServiceAddon(string $addon): bool
    {
        return in_array($addon, $this->service_addons ?? []);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending'    => ['label' => 'Pending', 'class' => 'badge-pending'],
            'confirmed'  => ['label' => 'Confirmed', 'class' => 'badge-confirmed'],
            'processing' => ['label' => 'In Progress', 'class' => 'badge-processing'],
            'completed'  => ['label' => 'Completed', 'class' => 'badge-completed'],
            'cancelled'  => ['label' => 'Cancelled', 'class' => 'badge-cancelled'],
            default      => ['label' => 'Unknown', 'class' => 'badge-primary'],
        };
    }

    /**
     * Generate unique order code: PTO-YYYYMMDD-XXXX
     */
    public static function generateOrderCode(): string
    {
        $date   = now()->format('Ymd');
        $suffix = strtoupper(substr(uniqid(), -4));
        $code   = "PTO-{$date}-{$suffix}";

        // Ensure uniqueness
        while (self::where('order_code', $code)->exists()) {
            $suffix = strtoupper(substr(uniqid(), -4));
            $code   = "PTO-{$date}-{$suffix}";
        }

        return $code;
    }
}
