<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // GET /api/customer/me
    // ─────────────────────────────────────────────────────────────────
    public function me(Request $request): JsonResponse
    {
        $customer = $request->user();

        return response()->json([
            'success'  => true,
            'customer' => [
                'id'              => $customer->id,
                'name'            => $customer->name,
                'phone'           => $customer->phone,
                'email'           => $customer->email,
                'nationality'     => $customer->nationality,
                'wa_verified_at'  => $customer->wa_verified_at?->toISOString(),
                'total_bookings'  => $customer->orders()->count(),
            ],
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // GET /api/customer/bookings
    // Returns all orders for the authenticated customer's WA number
    // ─────────────────────────────────────────────────────────────────
    public function bookings(Request $request): JsonResponse
    {
        $customer = $request->user();

        $bookings = Order::where('customer_phone', $customer->phone)
            ->with(['items.package', 'items.tier', 'payments'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return response()->json([
            'success'  => true,
            'bookings' => $bookings->map(fn($order) => $this->formatOrder($order)),
            'pagination' => [
                'current_page' => $bookings->currentPage(),
                'last_page'    => $bookings->lastPage(),
                'total'        => $bookings->total(),
            ],
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // GET /api/customer/bookings/{code}
    // ─────────────────────────────────────────────────────────────────
    public function bookingDetail(Request $request, string $code): JsonResponse
    {
        $customer = $request->user();

        $order = Order::where('order_code', $code)
            ->where('customer_phone', $customer->phone)
            ->with(['items.package', 'items.tier', 'payments'])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'booking' => $this->formatOrder($order, detail: true),
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // POST /api/customer/bookings/{code}/pay-remaining
    // ─────────────────────────────────────────────────────────────────
    public function payRemaining(Request $request, string $code): JsonResponse
    {
        $customer = $request->user();

        $order = Order::where('order_code', $code)
            ->where('customer_phone', $customer->phone)
            ->firstOrFail();

        if ($order->isFullyPaid()) {
            return response()->json(['success' => false, 'message' => 'This order is already fully paid.'], 400);
        }

        if ($order->status === 'cancelled') {
            return response()->json(['success' => false, 'message' => 'Cannot pay for a cancelled order.'], 400);
        }

        // This would trigger a new Midtrans SNAP token for the remaining amount
        // Will be implemented fully in Phase 3 BookingController
        return response()->json([
            'success' => true,
            'message' => 'Remaining payment initiated.',
            'amount'  => $order->remaining_amount,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // POST /api/customer/logout
    // ─────────────────────────────────────────────────────────────────
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // Format order for API response
    // ─────────────────────────────────────────────────────────────────
    protected function formatOrder(Order $order, bool $detail = false): array
    {
        $base = [
            'id'             => $order->id,
            'order_code'     => $order->order_code,
            'tracking_pin'   => $order->tracking_pin,
            'status'         => $order->status,
            'status_badge'   => $order->status_badge,
            'payment_status' => $order->payment_status,
            'total_amount'   => $order->total_amount,
            'paid_amount'    => $order->paid_amount,
            'remaining'      => $order->remaining_amount,
            'dp_percentage'  => $order->dp_percentage,
            'arrival_date'   => $order->arrival_date?->format('Y-m-d'),
            'special_occasion' => $order->special_occasion,
            'items_count'    => $order->items->count(),
            'created_at'     => $order->created_at->toISOString(),
            'items'          => $order->items->map(fn($item) => [
                'package_name'  => $item->package_name,
                'tier_name'     => $item->tier_name,
                'duration'      => $item->duration_label,
                'travel_date'   => $item->travel_date->format('Y-m-d'),
                'pax_count'     => $item->pax_count,
                'unit_price'    => $item->unit_price,
                'subtotal'      => $item->subtotal,
            ]),
        ];

        if ($detail) {
            $base += [
                'customer_name'    => $order->customer_name,
                'customer_phone'   => $order->customer_phone,
                'customer_email'   => $order->customer_email,
                'nationality'      => $order->nationality,
                'flight_number'    => $order->flight_number,
                'arrival_time'     => $order->arrival_time?->format('H:i'),
                'hotel_name'       => $order->hotel_name,
                'preferred_language'=> $order->preferred_language,
                'special_request'  => $order->special_request,
                'service_addons'   => $order->service_addons,
                'notes'            => $order->notes,
                'payments'         => $order->payments->map(fn($p) => [
                    'amount'    => $p->amount,
                    'type'      => $p->type,
                    'status'    => $p->midtrans_status,
                    'method'    => $p->midtrans_payment_type,
                    'paid_at'   => $p->paid_at?->toISOString(),
                ]),
            ];
        }

        return $base;
    }
}
