<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Package;
use App\Models\PackageTier;
use App\Models\PackageQuota;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    /**
     * Get session ID — stored in cookie/header, created if missing.
     */
    private function getSessionId(Request $request): string
    {
        // Accept explicit session ID from frontend (stored in localStorage)
        $sid = $request->header('X-Cart-Session') ?? $request->cookie('cart_session');

        if (!$sid) {
            $sid = (string) Str::uuid();
        }

        return $sid;
    }

    private function formatItem(Cart $item): array
    {
        $pkg  = $item->package;
        $tier = $item->tier;

        return [
            'id'           => $item->id,
            'package_id'   => $item->package_id,
            'tier_id'      => $item->tier_id,
            'travel_date'  => $item->travel_date?->format('Y-m-d'),
            'pax_count'    => $item->pax_count,
            'unit_price'   => $item->unit_price,
            'subtotal'     => $item->subtotal,
            'expires_at'   => $item->expires_at?->toISOString(),
            'package'      => $pkg ? [
                'id'             => $pkg->id,
                'name'           => $pkg->name,
                'slug'           => $pkg->slug,
                'thumbnail'      => $pkg->thumbnail ? asset('storage/' . $pkg->thumbnail) : null,
                'duration_label' => $pkg->duration_label,
            ] : null,
            'tier'         => $tier ? [
                'id'            => $tier->id,
                'name'          => $tier->name,
                'min_pax'       => $tier->min_pax,
                'max_pax'       => $tier->max_pax,
                'price_per_pax' => $tier->price_per_pax,
            ] : null,
        ];
    }

    /**
     * GET /api/public/cart
     * Returns all active cart items for this session.
     */
    public function index(Request $request)
    {
        $sid   = $this->getSessionId($request);
        $items = Cart::forSession($sid)->active()
            ->with(['package', 'tier'])
            ->get();

        $total = $items->sum('subtotal');

        return response()->json([
            'success'    => true,
            'session_id' => $sid,
            'items'      => $items->map(fn($i) => $this->formatItem($i)),
            'total'      => $total,
            'count'      => $items->count(),
        ])->cookie('cart_session', $sid, 60 * 24 * 7); // 7 days
    }

    /**
     * POST /api/public/cart
     * Add item to cart.
     */
    public function store(Request $request)
    {
        $request->validate([
            'package_id'  => 'required|exists:packages,id',
            'tier_id'     => 'required|exists:package_tiers,id',
            'travel_date' => 'required|date|after:today',
            'pax_count'   => 'required|integer|min:1|max:50',
        ]);

        $sid  = $this->getSessionId($request);
        $pkg  = Package::active()->findOrFail($request->package_id);
        $tier = PackageTier::where('package_id', $pkg->id)
            ->where('id', $request->tier_id)
            ->where('is_active', true)
            ->firstOrFail();

        // Validate pax against tier limits
        if ($request->pax_count < $tier->min_pax) {
            return response()->json([
                'success' => false,
                'message' => "Minimum {$tier->min_pax} persons required for {$tier->name} package.",
            ], 422);
        }
        if ($tier->max_pax && $request->pax_count > $tier->max_pax) {
            return response()->json([
                'success' => false,
                'message' => "Maximum {$tier->max_pax} persons for {$tier->name} package.",
            ], 422);
        }

        // Check quota availability
        $quota = PackageQuota::where('package_id', $pkg->id)
            ->where('date', $request->travel_date)
            ->first();

        if ($quota && $quota->remaining < $request->pax_count) {
            return response()->json([
                'success' => false,
                'message' => "Only {$quota->remaining} slots available on this date.",
            ], 422);
        }

        // Calculate price
        $unitPrice = $tier->price_per_pax;
        $subtotal  = $unitPrice * $request->pax_count;

        // Check if same package+tier+date combo already in cart → update
        $existing = Cart::forSession($sid)->active()
            ->where('package_id', $pkg->id)
            ->where('tier_id', $tier->id)
            ->where('travel_date', $request->travel_date)
            ->first();

        if ($existing) {
            $existing->update([
                'pax_count' => $request->pax_count,
                'unit_price'=> $unitPrice,
                'subtotal'  => $subtotal,
                'expires_at'=> now()->addHours(48),
            ]);
            $item = $existing->fresh(['package', 'tier']);
        } else {
            $item = Cart::create([
                'session_id'  => $sid,
                'package_id'  => $pkg->id,
                'tier_id'     => $tier->id,
                'travel_date' => $request->travel_date,
                'pax_count'   => $request->pax_count,
                'unit_price'  => $unitPrice,
                'subtotal'    => $subtotal,
                'expires_at'  => now()->addHours(48),
            ]);
            $item->load(['package', 'tier']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Added to cart!',
            'item'    => $this->formatItem($item),
        ], 201)->cookie('cart_session', $sid, 60 * 24 * 7);
    }

    /**
     * PUT /api/public/cart/{id}
     * Update pax_count of a cart item.
     */
    public function update(Request $request, $id)
    {
        $request->validate(['pax_count' => 'required|integer|min:1|max:50']);

        $sid  = $this->getSessionId($request);
        $item = Cart::forSession($sid)->active()->findOrFail($id);
        $tier = $item->tier;

        if ($tier && $request->pax_count < $tier->min_pax) {
            return response()->json(['success' => false, 'message' => "Min {$tier->min_pax} persons."], 422);
        }

        $item->update([
            'pax_count' => $request->pax_count,
            'subtotal'  => $item->unit_price * $request->pax_count,
            'expires_at'=> now()->addHours(48),
        ]);

        return response()->json([
            'success' => true,
            'item'    => $this->formatItem($item->fresh(['package', 'tier'])),
        ]);
    }

    /**
     * DELETE /api/public/cart/{id}
     * Remove one cart item.
     */
    public function destroy(Request $request, $id)
    {
        $sid  = $this->getSessionId($request);
        $item = Cart::forSession($sid)->active()->findOrFail($id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Item removed.']);
    }

    /**
     * DELETE /api/public/cart
     * Clear entire cart session.
     */
    public function clear(Request $request)
    {
        $sid = $this->getSessionId($request);
        Cart::forSession($sid)->delete();

        return response()->json(['success' => true, 'message' => 'Cart cleared.']);
    }
}
