<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PackageQuota;
use App\Models\Setting;
use App\Services\FonteeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function __construct(protected FonteeService $fontee) {}

    private function getSessionId(Request $request): string
    {
        return $request->header('X-Cart-Session')
            ?? $request->cookie('cart_session')
            ?? '';
    }

    /**
     * POST /api/public/bookings
     * Create booking from cart items — requires WA-OTP verified customer token.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'      => 'required|string|max:200',
            'customer_phone'     => 'required|string|max:30',
            'customer_email'     => 'nullable|email|max:200',
            'nationality'        => 'nullable|string|max:100',
            'arrival_date'       => 'nullable|date',
            'flight_number'      => 'nullable|string|max:30',
            'arrival_time'       => 'nullable|string',
            'hotel_name'         => 'nullable|string|max:200',
            'preferred_language' => 'nullable|string|max:50',
            'special_request'    => 'nullable|string|max:2000',
            'special_occasion'   => 'nullable|string|max:200',
            'service_addons'     => 'nullable|array',
            'service_addons.*'   => 'string',
            'payment_type'       => 'required|in:dp,full',
        ]);

        $sid = $this->getSessionId($request);

        // Get active cart items
        $cartItems = Cart::forSession($sid)->active()
            ->with(['package', 'tier'])
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.',
            ], 422);
        }

        // Get or create customer by phone
        $customer = Customer::firstOrCreate(
            ['phone' => $request->customer_phone],
            ['name' => $request->customer_name]
        );

        // Calculate totals
        $subtotal     = $cartItems->sum('subtotal');
        $dpPercentage = (int) Setting::get('dp_percentage', config('booking.dp_percentage', 50));
        $dpAmount     = (int) round($subtotal * $dpPercentage / 100);
        $paymentType  = $request->payment_type;
        $chargeAmount = $paymentType === 'dp' ? $dpAmount : $subtotal;

        // Determine travel date from first item (or arrival_date if provided)
        $travelDate = $request->arrival_date
            ?? $cartItems->first()->travel_date?->format('Y-m-d');

        DB::beginTransaction();
        try {
            // Create order
            $order = Order::create([
                'order_code'         => Order::generateOrderCode(),
                'tracking_pin'       => Customer::generateTrackingPin(),
                'customer_id'        => $customer->id,
                'customer_name'      => $request->customer_name,
                'customer_phone'     => $request->customer_phone,
                'customer_email'     => $request->customer_email,
                'nationality'        => $request->nationality,
                'arrival_date'       => $travelDate,
                'flight_number'      => $request->flight_number,
                'arrival_time'       => $request->arrival_time,
                'hotel_name'         => $request->hotel_name,
                'preferred_language' => $request->preferred_language ?? 'en',
                'special_request'    => $request->special_request,
                'special_occasion'   => $request->special_occasion,
                'service_addons'     => $request->service_addons ?? [],
                'subtotal'           => $subtotal,
                'dp_percentage'      => $dpPercentage,
                'dp_amount'          => $dpAmount,
                'total_amount'       => $subtotal,
                'paid_amount'        => 0,
                'payment_type'       => $paymentType,
                'payment_status'     => 'unpaid',
                'status'             => 'pending',
            ]);

            // Create order items (immutable snapshots)
            foreach ($cartItems as $cart) {
                $pkg  = $cart->package;
                $tier = $cart->tier;

                OrderItem::create([
                    'order_id'         => $order->id,
                    'package_id'       => $cart->package_id,
                    'tier_id'          => $cart->tier_id,
                    'travel_date'      => $cart->travel_date,
                    'pax_count'        => $cart->pax_count,
                    'unit_price'       => $cart->unit_price,
                    'subtotal'         => $cart->subtotal,
                    // Snapshots
                    'package_name'     => $pkg?->name,
                    'package_slug'     => $pkg?->slug,
                    'tier_name'        => $tier?->name,
                    'duration_days'    => $pkg?->duration_days,
                    'duration_nights'  => $pkg?->duration_nights,
                ]);
            }

            // Clear cart
            Cart::forSession($sid)->delete();

            DB::commit();

            // Generate Midtrans SNAP token
            $snapToken    = null;
            $snapRedirect = null;
            try {
                $midtransResult = $this->createMidtransTransaction($order, $chargeAmount);
                $snapToken      = $midtransResult['token'] ?? null;
                $snapRedirect   = $midtransResult['redirect_url'] ?? null;

                // Save token to order
                $order->update([
                    'midtrans_order_id'   => $order->order_code . '-' . time(),
                    'midtrans_snap_token' => $snapToken,
                ]);
            } catch (\Exception $e) {
                Log::error('Midtrans token generation failed', ['error' => $e->getMessage(), 'order' => $order->id]);
            }

            // Send WA notification (async — don't fail order if WA fails)
            try {
                $this->fontee->sendBookingConfirmation($order);
            } catch (\Exception $e) {
                Log::warning('WA notification failed', ['error' => $e->getMessage()]);
            }

            return response()->json([
                'success'       => true,
                'message'       => 'Booking created successfully!',
                'order_code'    => $order->order_code,
                'tracking_pin'  => $order->tracking_pin,
                'total_amount'  => $order->total_amount,
                'charge_amount' => $chargeAmount,
                'payment_type'  => $paymentType,
                'snap_token'    => $snapToken,
                'redirect_url'  => $snapRedirect,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Booking creation failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create booking. Please try again.',
            ], 500);
        }
    }

    /**
     * POST /api/public/bookings/{code}/pay
     * Get/refresh Midtrans SNAP token for an existing order.
     */
    public function initiatePayment(Request $request, $code)
    {
        $order = Order::where('order_code', $code)
            ->where('payment_status', 'unpaid')
            ->with(['items'])
            ->firstOrFail();

        $chargeAmount = $order->payment_type === 'dp'
            ? $order->dp_amount
            : $order->total_amount;

        try {
            $result = $this->createMidtransTransaction($order, $chargeAmount);

            $order->update([
                'midtrans_order_id'   => $order->order_code . '-' . time(),
                'midtrans_snap_token' => $result['token'] ?? null,
            ]);

            return response()->json([
                'success'       => true,
                'snap_token'    => $result['token'] ?? null,
                'redirect_url'  => $result['redirect_url'] ?? null,
                'charge_amount' => $chargeAmount,
            ]);
        } catch (\Exception $e) {
            Log::error('Payment initiation failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Payment initiation failed. Please try again.',
            ], 500);
        }
    }

    /**
     * Create Midtrans SNAP transaction.
     */
    private function createMidtransTransaction(Order $order, int $amount): array
    {
        $serverKey = config('services.midtrans.server_key');
        $isProduction = config('services.midtrans.is_production', false);

        $baseUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $orderId = $order->order_code . '-' . time();

        $payload = [
            'transaction_details' => [
                'order_id'      => $orderId,
                'gross_amount'  => $amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'phone'      => $order->customer_phone,
                'email'      => $order->customer_email ?? 'noreply@putratour.com',
            ],
            'item_details' => $order->items->map(fn($item) => [
                'id'       => (string) $item->id,
                'price'    => $item->unit_price,
                'quantity' => $item->pax_count,
                'name'     => is_array($item->package_name)
                    ? ($item->package_name['en'] ?? 'Tour Package')
                    : ($item->package_name ?? 'Tour Package'),
            ])->toArray(),
            'callbacks' => [
                'finish' => url('/payment/success'),
            ],
            'expiry' => [
                'unit'     => 'hours',
                'duration' => 24,
            ],
        ];

        // Add DP label if partial payment
        if ($order->payment_type === 'dp') {
            $payload['item_details'] = [[
                'id'       => 'DP-' . $order->order_code,
                'price'    => $amount,
                'quantity' => 1,
                'name'     => 'Down Payment (' . $order->dp_percentage . '%) - ' . $order->order_code,
            ]];
        }

        $response = \Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')
            ->timeout(30)
            ->post($baseUrl, $payload);

        if (!$response->successful()) {
            throw new \RuntimeException('Midtrans API error: ' . $response->body());
        }

        return $response->json();
    }
}
