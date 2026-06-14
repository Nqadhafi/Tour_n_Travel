<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageQuota;
use Carbon\Carbon;
use Illuminate\Http\Request;

class QuotaController extends Controller
{
    /**
     * GET /api/public/quota/{slug}?date=YYYY-MM-DD
     * Check availability for a specific date.
     */
    public function check(Request $request, $slug)
    {
        $package = Package::active()->where('slug', $slug)->firstOrFail();
        $date    = $request->get('date');

        if (!$date || !strtotime($date)) {
            return response()->json([
                'success'   => true,
                'remaining' => null,
                'label'     => 'Available',
            ]);
        }

        $quota = PackageQuota::where('package_id', $package->id)
            ->where('date', Carbon::parse($date)->toDateString())
            ->first();

        if (!$quota) {
            // No quota set — check package default max_pax_per_day
            $maxPaxPerDay = $package->max_pax_per_day;
            return response()->json([
                'success'   => true,
                'remaining' => $maxPaxPerDay ?? null,
                'max'       => $maxPaxPerDay,
                'is_closed' => false,
                'label'     => $maxPaxPerDay ? "Up to {$maxPaxPerDay} slots" : 'Available',
            ]);
        }

        if ($quota->is_closed) {
            return response()->json([
                'success'   => true,
                'remaining' => 0,
                'max'       => $quota->max_pax,
                'is_closed' => true,
                'label'     => 'Closed on this date',
            ]);
        }

        $remaining = $quota->remaining;

        return response()->json([
            'success'   => true,
            'remaining' => $remaining,
            'max'       => $quota->max_pax,
            'booked'    => $quota->booked_pax,
            'is_closed' => false,
            'label'     => $remaining <= 0 ? 'Fully booked' : "{$remaining} slots available",
        ]);
    }
}
