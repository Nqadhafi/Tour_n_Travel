<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * GET /api/public/track/{pin}
     * Look up an order by tracking PIN (4-digit alphanumeric).
     */
    public function show(Request $request, $pin)
    {
        $order = Order::where('tracking_pin', strtoupper($pin))
            ->with(['items', 'payments', 'latestPayment'])
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'No booking found with this PIN. Please check and try again.',
            ], 404);
        }

        $items = $order->items->map(function ($item) {
            return [
                'id'             => $item->id,
                'package_name'   => $item->package_name,
                'tier_name'      => $item->tier_name,
                'travel_date'    => $item->travel_date?->format('Y-m-d'),
                'pax_count'      => $item->pax_count,
                'unit_price'     => $item->unit_price,
                'subtotal'       => $item->subtotal,
                'duration_label' => $item->duration_days
                    ? ($item->duration_nights
                        ? "{$item->duration_days}D/{$item->duration_nights}N"
                        : "{$item->duration_days} Days")
                    : null,
                'package_slug'   => $item->package_slug,
            ];
        });

        $payments = $order->payments->map(fn($p) => [
            'id'         => $p->id,
            'type'       => $p->type,
            'amount'     => $p->amount,
            'status'     => $p->status,
            'paid_at'    => $p->paid_at?->format('Y-m-d H:i'),
            'method'     => $p->payment_method,
        ]);

        return response()->json([
            'success' => true,
            'data'    => [
                'order_code'     => $order->order_code,
                'tracking_pin'   => $order->tracking_pin,
                'customer_name'  => $order->customer_name,
                'customer_phone' => substr($order->customer_phone, 0, 4) . '****' . substr($order->customer_phone, -3),
                'arrival_date'   => $order->arrival_date?->format('Y-m-d'),
                'hotel_name'     => $order->hotel_name,
                'status'         => $order->status,
                'status_badge'   => $order->status_badge,
                'payment_status' => $order->payment_status,
                'payment_type'   => $order->payment_type,
                'subtotal'       => $order->subtotal,
                'dp_percentage'  => $order->dp_percentage,
                'dp_amount'      => $order->dp_amount,
                'total_amount'   => $order->total_amount,
                'paid_amount'    => $order->paid_amount,
                'remaining'      => $order->remaining_amount,
                'created_at'     => $order->created_at->format('Y-m-d H:i'),
                'confirmed_at'   => $order->confirmed_at?->format('Y-m-d H:i'),
                'items'          => $items,
                'payments'       => $payments,
            ],
        ]);
    }
}
