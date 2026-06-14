<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'payment_code', 'type', 'amount',
        'midtrans_transaction_id', 'midtrans_payment_type', 'midtrans_status',
        'midtrans_raw_response', 'paid_at',
    ];

    protected $casts = [
        'midtrans_raw_response' => 'array',
        'paid_at'               => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isSettled(): bool
    {
        return in_array($this->midtrans_status, ['settlement', 'capture']);
    }

    public function isFailed(): bool
    {
        return in_array($this->midtrans_status, ['deny', 'cancel', 'expire']);
    }

    public static function generatePaymentCode(string $orderCode): string
    {
        return 'PAY-' . $orderCode . '-' . strtoupper(substr(uniqid(), -4));
    }
}
